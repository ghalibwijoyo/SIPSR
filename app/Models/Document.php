<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasUuids, Prunable, SoftDeletes;

    protected $fillable = [
        'nomor_dokumen',
        'nama_dokumen',
        'bank_id',
        'category_id',
        'tanggal_dokumen',
        'deskripsi',
        'file_path',
        'file_name',
        'uploader_id',
        'updated_by_id',
        'deleted_by_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_dokumen' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get the prunable model query.
     * Documents that have been in the recycle bin for more than 30 days will be permanently deleted.
     */
    public function prunable()
    {
        return static::onlyTrashed()->where('deleted_at', '<=', now()->subDays(30));
    }

    /**
     * Prepare the model for pruning.
     * Hapus file fisik dari storage saat model ini di-prune oleh scheduler.
     */
    protected function pruning(): void
    {
        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($this->file_path)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($this->file_path);
        }
    }

    // ─── Query Scopes ──────────────────────────────────────

    public function scopeSearch($query, $search)
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('nomor_dokumen', 'LIKE', "%{$search}%")
                ->orWhere('nama_dokumen', 'LIKE', "%{$search}%")
                ->orWhereHas('uploader', function ($q2) use ($search) {
                    $q2->where('nama_lengkap', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('category', function ($q2) use ($search) {
                    $q2->where('nama', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('bank', function ($q2) use ($search) {
                    $q2->where('nama', 'LIKE', "%{$search}%");
                });
        });
    }

    public function scopeByCategory($query, $categoryId)
    {
        if (empty($categoryId)) return $query;
        return is_array($categoryId) ? $query->whereIn('category_id', $categoryId) : $query->where('category_id', $categoryId);
    }

    public function scopeByBank($query, $bankId)
    {
        if (empty($bankId)) return $query;
        return is_array($bankId) ? $query->whereIn('bank_id', $bankId) : $query->where('bank_id', $bankId);
    }

    public function scopeByUploader($query, $uploaderId)
    {
        if (empty($uploaderId)) return $query;
        return is_array($uploaderId) ? $query->whereIn('uploader_id', $uploaderId) : $query->where('uploader_id', $uploaderId);
    }

    public function scopeDateRange($query, $from, $to)
    {
        if ($from) {
            $query->whereDate('tanggal_dokumen', '>=', $from);
        }
        if ($to) {
            $query->whereDate('tanggal_dokumen', '<=', $to);
        }

        return $query;
    }

    public function scopeByFormat($query, $formats)
    {
        if (! $formats || empty($formats)) {
            return $query;
        }

        if (! is_array($formats)) {
            $formats = [$formats];
        }

        $extensions = [];
        foreach ($formats as $format) {
            if ($format === 'pdf') $extensions[] = 'pdf';
            elseif ($format === 'doc') array_push($extensions, 'doc', 'docx');
            elseif ($format === 'xls') array_push($extensions, 'xls', 'xlsx');
            elseif ($format === 'ppt') array_push($extensions, 'ppt', 'pptx');
            elseif ($format === 'img') array_push($extensions, 'jpg', 'jpeg', 'png');
            elseif ($format === 'zip') array_push($extensions, 'zip', 'rar');
        }

        if (!empty($extensions)) {
            $query->where(function ($q) use ($extensions) {
                foreach ($extensions as $ext) {
                    $q->orWhere('file_name', 'LIKE', '%.' . $ext);
                }
            });
        }

        return $query;
    }

    // ─── Relationships ─────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id')->withTrashed();
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id')->withTrashed();
    }

    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by_id')->withTrashed();
    }

    public function histories(): HasMany
    {
        return $this->hasMany(DocumentHistory::class);
    }

    public function shareLinks(): HasMany
    {
        return $this->hasMany(DocumentShareLink::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    // ─── File Response Helpers ─────────────────────────────

    /**
     * Mengembalikan response untuk download file dokumen ini.
     */
    public function getDownloadResponse()
    {
        if (! \Illuminate\Support\Facades\Storage::disk('local')->exists($this->file_path)) {
            return false;
        }
        return \Illuminate\Support\Facades\Storage::disk('local')->download($this->file_path, $this->file_name);
    }

    /**
     * Mengembalikan response untuk preview (stream) file dokumen ini.
     */
    public function getPreviewResponse()
    {
        if (! \Illuminate\Support\Facades\Storage::disk('local')->exists($this->file_path)) {
            return false;
        }
        $mimeType = \Illuminate\Support\Facades\Storage::disk('local')->mimeType($this->file_path);
        return response()->file(
            \Illuminate\Support\Facades\Storage::disk('local')->path($this->file_path),
            ['Content-Type' => $mimeType]
        );
    }

    /**
     * Get the Bootstrap Icon class based on the file extension.
     */
    public function getIconClass(): string
    {
        $ext = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));

        return match (true) {
            $ext === 'pdf' => 'bi-file-earmark-pdf text-danger',
            in_array($ext, ['doc', 'docx']) => 'bi-file-earmark-word text-primary',
            in_array($ext, ['xls', 'xlsx']) => 'bi-file-earmark-excel text-success',
            in_array($ext, ['ppt', 'pptx']) => 'bi-file-earmark-play text-warning',
            in_array($ext, ['jpg', 'jpeg', 'png']) => 'bi-file-earmark-image text-info',
            in_array($ext, ['zip', 'rar']) => 'bi-file-earmark-zip text-secondary',
            default => 'bi-file-earmark-text text-secondary',
        };
    }
}
