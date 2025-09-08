<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corto extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'video_url', 'director', 'duration',
        'category_id', 'curator_id', 'evaluation_status', 'assigned_at',
        'completed_at', 'final_score', 'curator_notes'
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'completed_at' => 'datetime',
        'final_score' => 'decimal:2'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function curator()
    {
        return $this->belongsTo(User::class, 'curator_id');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function scopeForCurator($query, $curatorId)
    {
        return $query->where('curator_id', $curatorId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('evaluation_status', $status);
    }

    public function getProgressPercentage()
    {
        $totalSubcategories = \App\Models\Subcategory::where('active', true)->count();
        $completedEvaluations = $this->evaluations()->count();
        
        return $totalSubcategories > 0 ? ($completedEvaluations / $totalSubcategories) * 100 : 0;
    }
}