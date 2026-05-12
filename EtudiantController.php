<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller; 
use App\Models\Etudiant;           
use Illuminate\Http\Request;
class EtudiantController extends Controller 
{  public function index(){ 
    // On vérifie si on récupère bien les données
    $etudiants = Etudiant::all(); 
    return response()->json($etudiants); 
}

    public function store(Request $request) {
        $data = $request->validate([
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'email' => 'required|email|unique:etudiants',
            'date_naissance' => 'required|date',
            'note' => 'required|numeric|between:0,20',
        ]);
        return Etudiant::create($data);
    }

    public function show(Etudiant $etudiant) { return $etudiant; }

    public function destroy(Etudiant $etudiant) {
        $etudiant->delete();
        return response()->noContent();
    }
}