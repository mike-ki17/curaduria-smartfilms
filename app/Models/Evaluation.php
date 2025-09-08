<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = ['corto_id', 'subcategory_id', 'curator_id', 'score', 'comments'];

    public function corto()
    {
        return $this->belongsTo(Corto::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function curator()
    {
        return $this->belongsTo(User::class, 'curator_id');
    }
}