<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resena extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cita_id',
        'calificacion',
        'comentario',
        'visible',
    ];

    protected function casts(): array
    {
        return [
            'calificacion' => 'integer',
            'visible' => 'boolean',
        ];
    }

    /**
     * Relación con usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con cita
     */
    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    /**
     * Scope para reseñas visibles
     */
    public function scopeVisibles($query)
    {
        return $query->where('visible', true);
    }

    /**
     * Scope para reseñas ocultas
     */
    public function scopeOcultas($query)
    {
        return $query->where('visible', false);
    }

    /**
     * Scope para reseñas con calificación mínima
     */
    public function scopeConCalificacionMinima($query, $minimo)
    {
        return $query->where('calificacion', '>=', $minimo);
    }

    /**
     * Obtener las estrellas como HTML
     */
    public function getEstrellasHtmlAttribute(): string
    {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->calificacion) {
                $html .= '<i class="bi bi-star-fill text-warning"></i>';
            } else {
                $html .= '<i class="bi bi-star text-muted"></i>';
            }
        }
        return $html;
    }

    /**
     * Obtener texto de calificación
     */
    public function getTextoCalificacionAttribute(): string
    {
        return match($this->calificacion) {
            5 => 'Excelente',
            4 => 'Muy bueno',
            3 => 'Bueno',
            2 => 'Regular',
            1 => 'Malo',
            default => 'Sin calificar',
        };
    }
}