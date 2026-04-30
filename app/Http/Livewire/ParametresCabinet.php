<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Infocabinet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ParametresCabinet extends Component
{
    use WithFileUploads;

    // Français
    public $NomCabFr;
    public $Specialite1Fr;
    public $Specialite2fr;
    public $Specialite3Fr;
    public $AdresseFr1;
    public $AdresseFr2;
    public $ContactFR;
    public $DrFr;

    // Arabe
    public $NomCabAr;
    public $Specialite1Ar;
    public $Specialite2Ar;
    public $Specialite3Ar;
    public $AdresseL1AR;
    public $AdresseL2AR;
    public $ContactAR;
    public $DrAr;

    // Commun
    public $AdresseMail;
    public $TelephonePublic;
    public $piedPage;
    public $nom_application;

    // Logo
    public $logoFile;
    public $logoActuel;

    // Image en-tête imprimés
    public $enteteImageFile;
    public $enteteImageActuel;

    // Image pied de page imprimés
    public $piedImageFile;
    public $piedImageActuel;

    public function mount()
    {
        $cabinet = Infocabinet::where('idEntete', Auth::user()->fkidcabinet)->first();
        if ($cabinet) {
            $this->NomCabFr     = $cabinet->NomCabFr;
            $this->Specialite1Fr = $cabinet->Specialite1Fr;
            $this->Specialite2fr = $cabinet->Specialite2fr;
            $this->Specialite3Fr = $cabinet->Specialite3Fr;
            $this->AdresseFr1   = $cabinet->AdresseFr1;
            $this->AdresseFr2   = $cabinet->AdresseFr2;
            $this->ContactFR    = $cabinet->ContactFR;
            $this->DrFr         = $cabinet->DrFr;

            $this->NomCabAr     = $cabinet->NomCabAr;
            $this->Specialite1Ar = $cabinet->Specialite1Ar;
            $this->Specialite2Ar = $cabinet->Specialite2Ar;
            $this->Specialite3Ar = $cabinet->Specialite3Ar;
            $this->AdresseL1AR  = $cabinet->AdresseL1AR;
            $this->AdresseL2AR  = $cabinet->AdresseL2AR;
            $this->ContactAR    = $cabinet->ContactAR;
            $this->DrAr         = $cabinet->DrAr;

            $this->AdresseMail  = $cabinet->AdresseMail;
            $this->TelephonePublic = $cabinet->TelephonePublic;
            $this->piedPage     = $cabinet->piedPage ?? '';
            $this->nom_application = $cabinet->nom_application ?? '';
            $this->logoActuel        = $cabinet->logo ?? null;
            $this->enteteImageActuel = $cabinet->entete_image ?? null;
            $this->piedImageActuel   = $cabinet->pied_image ?? null;
        }
    }

    public function save()
    {
        $cabinet = Infocabinet::where('idEntete', Auth::user()->fkidcabinet)->first();
        if (!$cabinet) {
            session()->flash('error', 'Cabinet introuvable.');
            return;
        }

        $data = [
            'NomCabFr'     => $this->NomCabFr,
            'Specialite1Fr' => $this->Specialite1Fr,
            'Specialite2fr' => $this->Specialite2fr,
            'Specialite3Fr' => $this->Specialite3Fr,
            'AdresseFr1'   => $this->AdresseFr1,
            'AdresseFr2'   => $this->AdresseFr2,
            'ContactFR'    => $this->ContactFR,
            'DrFr'         => $this->DrFr,
            'NomCabAr'     => $this->NomCabAr,
            'Specialite1Ar' => $this->Specialite1Ar,
            'Specialite2Ar' => $this->Specialite2Ar,
            'Specialite3Ar' => $this->Specialite3Ar,
            'AdresseL1AR'  => $this->AdresseL1AR,
            'AdresseL2AR'  => $this->AdresseL2AR,
            'ContactAR'    => $this->ContactAR,
            'DrAr'         => $this->DrAr,
            'AdresseMail'  => $this->AdresseMail,
            'TelephonePublic' => $this->TelephonePublic,
            'piedPage'     => $this->piedPage,
            'nom_application' => $this->nom_application ?: null,
        ];

        // Gestion logo
        if ($this->logoFile) {
            if ($this->logoActuel && file_exists(public_path($this->logoActuel))) {
                @unlink(public_path($this->logoActuel));
            }
            $data['logo'] = $this->_saveUpload($this->logoFile, 'logos', 'logo');
            $this->logoActuel = $data['logo'];
            $this->logoFile = null;
        }

        // Gestion image en-tête
        if ($this->enteteImageFile) {
            if ($this->enteteImageActuel && file_exists(public_path($this->enteteImageActuel))) {
                @unlink(public_path($this->enteteImageActuel));
            }
            $data['entete_image'] = $this->_saveUpload($this->enteteImageFile, 'entetes', 'entete');
            $this->enteteImageActuel = $data['entete_image'];
            $this->enteteImageFile = null;
        }

        // Gestion image pied de page
        if ($this->piedImageFile) {
            if ($this->piedImageActuel && file_exists(public_path($this->piedImageActuel))) {
                @unlink(public_path($this->piedImageActuel));
            }
            $data['pied_image'] = $this->_saveUpload($this->piedImageFile, 'pieds', 'pied');
            $this->piedImageActuel = $data['pied_image'];
            $this->piedImageFile = null;
        }

        $cabinet->fill($data)->save();
        session()->flash('success', 'Paramètres enregistrés avec succès.');
    }

    private function _saveUpload($file, string $subdir, string $prefix): string
    {
        $ext = $file->getClientOriginalExtension();
        $filename = $prefix . '_' . Auth::user()->fkidcabinet . '_' . time() . '.' . $ext;
        $destDir = public_path('uploads' . DIRECTORY_SEPARATOR . $subdir);
        if (!is_dir($destDir)) mkdir($destDir, 0755, true);
        file_put_contents($destDir . DIRECTORY_SEPARATOR . $filename, file_get_contents($file->getRealPath()));
        return 'uploads/' . $subdir . '/' . $filename;
    }

    public function supprimerLogo()
    {
        $cabinet = Infocabinet::where('idEntete', Auth::user()->fkidcabinet)->first();
        if ($cabinet && $cabinet->logo) {
            if (file_exists(public_path($cabinet->logo))) @unlink(public_path($cabinet->logo));
            $cabinet->logo = null;
            $cabinet->save();
            $this->logoActuel = null;
        }
    }

    public function supprimerEnteteImage()
    {
        $cabinet = Infocabinet::where('idEntete', Auth::user()->fkidcabinet)->first();
        if ($cabinet && $cabinet->entete_image) {
            if (file_exists(public_path($cabinet->entete_image))) @unlink(public_path($cabinet->entete_image));
            $cabinet->entete_image = null;
            $cabinet->save();
            $this->enteteImageActuel = null;
        }
    }

    public function supprimerPiedImage()
    {
        $cabinet = Infocabinet::where('idEntete', Auth::user()->fkidcabinet)->first();
        if ($cabinet && $cabinet->pied_image) {
            if (file_exists(public_path($cabinet->pied_image))) @unlink(public_path($cabinet->pied_image));
            $cabinet->pied_image = null;
            $cabinet->save();
            $this->piedImageActuel = null;
        }
    }

    public function render()
    {
        return view('livewire.parametres-cabinet');
    }
}
