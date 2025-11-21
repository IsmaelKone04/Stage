<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Forage extends Model
{
    use HasFactory;

    protected $fillable = [
        "puits_id", "bloc_id", "WD_m", "WD_ft", "FTM_au_TD", "rigs_id", "observations", "objectifs", 
        "duree", "variations", "budget_afe", "cout_usd", "operateurs_id",
        "horizons_fores", "formation", "statuts", "td_m", "td_ft", "kb",
        "profondeur_eau", "date_fin", "date_debut", "Type",
    ];

    // Ajoutez les accesseurs aux résultats
    protected $appends = ['duree_calculee', 'duree_formatee'];

    public function puits()
    {
        return $this->belongsTo(Puits::class, 'puits_id');
    }

    public function operateur() 
    { 
        return $this->belongsTo(Operateurs::class, 'operateurs_id'); 
    }

    public function rig()
    {
        return $this->belongsTo(Rigs::class, 'rigs_id');
    }

    public function bloc()
    {
        return $this->belongsTo(Bloc::class, 'bloc_id');
    }

    /**
     * Calcul de la durée en jours (nombre entier)
     */
    public function getDureeCalculeeAttribute()
    {
        if ($this->date_debut && $this->date_fin) {
            $jours = Carbon::parse($this->date_debut)->diffInDays($this->date_fin);
            return $jours . ' jours';
        }
        
        if ($this->date_debut) {
            $jours = Carbon::parse($this->date_debut)->diffInDays(now());
            return 'En cours (' . $jours . ' jours)';
        }
        
        return 'N/A';
    }

    /**
     * Formatage complet de la durée
     */
    public function getDureeFormateeAttribute()
    {
        $jours = $this->duree_calculee;
        
        if ($jours === null) {
            return 'N/A';
        }
        
        if ($this->date_fin === null) {
            return "En cours ($jours jours)";
        }
        
        // Calcul plus détaillé pour le formatage
        if ($this->date_debut && $this->date_fin) {
            $debut = Carbon::parse($this->date_debut);
            $fin = Carbon::parse($this->date_fin);
            $diff = $debut->diff($fin);
            
            $result = '';
            if ($diff->y > 0) {
                $result .= $diff->y . ' an' . ($diff->y > 1 ? 's' : '') . ', ';
            }
            if ($diff->m > 0) {
                $result .= $diff->m . ' mois, ';
            }
            $result .= $diff->d . ' jour' . ($diff->d > 1 ? 's' : '');
            
            return $result . " ($jours jours)";
        }
        
        return "$jours jours";
    }

    /**
     * Accesseur pour la durée affichage simple
     */
    public function getDureeAffichageAttribute()
    {
        $jours = $this->duree_calculee;
        
        if ($jours === null) {
            return 'N/A';
        }
        
        if ($this->date_fin === null) {
            return "En cours ($jours j)";
        }
        
        return "$jours jours";
    }

    /**
     * calcule et retourne la variation (Budget - cout réel)
     * @return float|null
     */
    public function getVariationAttribute()
    {
        // 1. Récupère les valeurs du budget et du coût
        $budget = $this->budget_afe;
        $cout = $this->cout_usd;
        $variation = $this->budget_afe - $this->cout_usd;
        
        // 2. Vérifi que les deux valeurs existentavant de calculer
        if (is_numeric($budget) && is_numeric($cout)) {

            // la variation est budget_afe - coust_usd
            return $variation;

            // Retourne null si les données sont incomplètes
            //return null;
        }
    }

}