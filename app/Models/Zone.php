<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
        'description',
        'parent_id',
        'level',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Types de zones
    const TYPE_DEPARTMENT = 'department';
    const TYPE_CIRCONSCRIPTION = 'circonscription';
    const TYPE_COMMUNE = 'commune';
    const TYPE_ARRONDISSEMENT = 'arrondissement';
    const TYPE_VILLAGE = 'village';
    const TYPE_BUREAU_VOTE = 'bureau_vote';

    // Niveaux hiérarchiques
    const LEVEL_DEPARTMENT = 1;
    const LEVEL_CIRCONSCRIPTION = 2;
    const LEVEL_COMMUNE = 3;
    const LEVEL_ARRONDISSEMENT = 4;
    const LEVEL_VILLAGE = 5;
    const LEVEL_BUREAU_VOTE = 6;

    /**
     * Relation parent (zone supérieure)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Zone::class, 'parent_id');
    }

    /**
     * Relation enfants (zones inférieures)
     */
    public function children(): HasMany
    {
        return $this->hasMany(Zone::class, 'parent_id');
    }

    /**
     * Départements (niveau 1)
     */
    public function departments(): HasMany
    {
        return $this->hasMany(Zone::class, 'parent_id')->where('level', self::LEVEL_DEPARTMENT);
    }

    /**
     * Circonscriptions (niveau 2)
     */
    public function circonscriptions(): HasMany
    {
        return $this->hasMany(Zone::class, 'parent_id')->where('level', self::LEVEL_CIRCONSCRIPTION);
    }

    /**
     * Communes (niveau 3)
     */
    public function communes(): HasMany
    {
        return $this->hasMany(Zone::class, 'parent_id')->where('level', self::LEVEL_COMMUNE);
    }

    /**
     * Arrondissements (niveau 4)
     */
    public function arrondissements(): HasMany
    {
        return $this->hasMany(Zone::class, 'parent_id')->where('level', self::LEVEL_ARRONDISSEMENT);
    }

    /**
     * Villages (niveau 5)
     */
    public function villages(): HasMany
    {
        return $this->hasMany(Zone::class, 'parent_id')->where('level', self::LEVEL_VILLAGE);
    }

    /**
     * Bureaux de vote (niveau 6)
     */
    public function bureauxVote(): HasMany
    {
        return $this->hasMany(Zone::class, 'parent_id')->where('level', self::LEVEL_BUREAU_VOTE);
    }

    /**
     * Scope pour les départements
     */
    public function scopeDepartments($query)
    {
        return $query->where('level', self::LEVEL_DEPARTMENT);
    }

    /**
     * Scope pour les circonscriptions
     */
    public function scopeCirconscriptions($query)
    {
        return $query->where('level', self::LEVEL_CIRCONSCRIPTION);
    }

    /**
     * Scope pour les communes
     */
    public function scopeCommunes($query)
    {
        return $query->where('level', self::LEVEL_COMMUNE);
    }

    /**
     * Récupère toutes les circonscriptions d'un département
     */
    public static function getCirconscriptionsByDepartment($departmentId)
    {
        return self::where('parent_id', $departmentId)
            ->where('level', self::LEVEL_CIRCONSCRIPTION)
            ->get();
    }

    /**
     * Récupère toutes les communes d'une circonscription
     */
    public static function getCommunesByCirconscription($circonscriptionId)
    {
        return self::where('parent_id', $circonscriptionId)
            ->where('level', self::LEVEL_COMMUNE)
            ->get();
    }

    /**
     * Compte le nombre d'enfants par type
     */
    public function countChildren($level)
    {
        return $this->children()->where('level', $level)->count();
    }

    /**
     * Accesseur pour le type formaté
     */
    public function getTypeFormattedAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_DEPARTMENT => 'Département',
            self::TYPE_CIRCONSCRIPTION => 'Circonscription',
            self::TYPE_COMMUNE => 'Commune',
            self::TYPE_ARRONDISSEMENT => 'Arrondissement',
            self::TYPE_VILLAGE => 'Village',
            self::TYPE_BUREAU_VOTE => 'Bureau de Vote',
            default => 'Inconnu'
        };
    }

    /**
     * Vérifie si la zone a des enfants
     */
    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    /**
     * Chemin hiérarchique complet
     */
    public function getHierarchyPath(): string
    {
        $path = [];
        $current = $this;

        while ($current) {
            $path[] = $current->name;
            $current = $current->parent;
        }

        return implode(' → ', array_reverse($path));
    }
}
