<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Company extends Model
{
    use HasFactory;

    protected $table = 'companies';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $fillable = [
        'social_name',
        'alias_name',
        'document_company',
        'document_company_secondary',
        'information',
        'logo',
        'status',
        'zipcode',
        'street',
        'number',
        'complement',
        'neighborhood',
        'city',
        'state',
        'phone',
        'cell_phone',
        'email',
        'whatsapp',
        'telegram',
        'additional_email',
    ];

    /**
     * Relacionamentos
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function ocorrencias()
    {
        return $this->hasMany(Ocorrencia::class);
    }

    /**
     * Accerssors and Mutators
     */
    public function getlogo()
    {
        try {
            // O upload da logo salva no disco default (R2) — ver CompanyForm.
            if (empty($this->logo) || ! Storage::disk()->exists($this->logo)) {
                return asset('theme/images/image.jpg');
            }

            return Storage::url($this->logo);
        } catch (\Throwable $e) {
            // Nunca derruba a página por causa da imagem (ex.: disco default
            // mal configurado no ambiente).
            return asset('theme/images/image.jpg');
        }
    }

    public function logoPathForPdf(): string
    {
        if (! empty($this->logo)) {
            try {
                // O logo vive no R2. O dompdf precisa de um caminho local, então
                // baixamos uma cópia para o disco local (cache por md5 do path).
                $disk = Storage::disk();
                if ($disk->exists($this->logo)) {
                    $local = Storage::disk('local');
                    $temp = 'temp/pdf/'.md5($this->logo).'.'.pathinfo($this->logo, PATHINFO_EXTENSION);

                    if (! $local->exists($temp)) {
                        $local->put($temp, $disk->get($this->logo));
                    }

                    return $local->path($temp);
                }
            } catch (\Throwable $e) {
                // Cai nos fallbacks abaixo.
            }

            // Compatibilidade com logos antigas salvas no disco local.
            if (file_exists(storage_path('app/public/'.$this->logo))) {
                return storage_path('app/public/'.$this->logo);
            }
        }

        return public_path('theme/images/image.jpg');
    }
}
