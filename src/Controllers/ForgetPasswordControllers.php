<?php 
namespace Src\Controllers;
use Src\Models\ForgotPasswordModel;

class ForgetPasswordControllers {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function requestReset($email) {
        $user = $this->model->getUserByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(32)); // Générer un token sécurisé
            $this->model->saveToken($user['id'], $token);

            // Envoi du mail (simplifié ici)
            $resetLink = "http://todolist.local/index.php?page=Reset&token=" . $token;
            mail($email, "Réinitialisation du mot de passe", "Cliquez ici pour réinitialiser : $resetLink");

            return true;
        }
        return false;
    }

    public function resetPassword($token, $newPassword) {
        return $this->model->resetPassword($token, $newPassword);
    }
}
