<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Api\AnnonceController;
use App\Http\Controllers\Api\CommandeController;


Route::post('login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Identifiants invalides'], 401);
    }

    $token = $user->createToken('api-token')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token
    ]);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('logout', function (Request $request) {
        $user = $request->user();
        if ($user) {
            $token = null;
            if (method_exists($user, 'currentAccessToken')) {
                $token = $user->currentAccessToken();
            }

            /** @var \Laravel\Sanctum\PersonalAccessToken|null $token */
            $token = $user->currentAccessToken();

            if ($token) {
                $token->delete();
                return response()->json(['message' => 'Déconnexion réussie']);
            }


            if (method_exists($user, 'tokens')) {
                $user->tokens()->delete();
                return response()->json(['message' => 'Déconnexion réussie']);
            }

            return response()->json(['message' => 'Aucun token trouvé pour l\'utilisateur'], 200);
        }

        return response()->json(['message' => 'Utilisateur non connecté'], 401);
    });



    // // Toutes les routes sécurisées
    // Route::apiResource('annonces', App\Http\Controllers\Api\AnnonceController::class);
    // Route::get('commandes', [App\Http\Controllers\Api\CommandeController::class, 'index']);
    // Route::post('commandes', [App\Http\Controllers\Api\CommandeController::class, 'store']);
    // Route::patch('commandes/{commande}/status', [App\Http\Controllers\Api\CommandeController::class, 'updateStatus']);

    Route::middleware(['auth:sanctum', 'role:agence'])->group(function () {

        Route::apiResource('annonces', AnnonceController::class);

        Route::get('commandes', [CommandeController::class, 'index']);

        Route::patch('commandes/{commande}/status', [CommandeController::class, 'updateStatus']);
        
    });


    Route::middleware('auth:sanctum')->group(function () {

        Route::get('annonces', [AnnonceController::class, 'index']);

        Route::get('annonces/{annonce}', [AnnonceController::class, 'show']);

        Route::post('commandes', [CommandeController::class, 'store']);

    });

});
