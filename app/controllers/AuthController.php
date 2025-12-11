<?php
namespace App\controllers;

use Config\database\Methods;
use Config\utils\Utils;

class AuthController {

    public function sign_up($request) {

        if (!isset($request->name, $request->email, $request->password)) {
            return [
                "error" => true,
                "msg"   => "missing_fields"
            ];
        }

        $obj = new \stdClass();

        $obj->query = "
            INSERT INTO users (name, email, phone, password)
            VALUES (:name, :email, :phone, :password)
            RETURNING id;
        ";

        $obj->params = [
            ":name"     => $request->name,
            ":email"    => $request->email,
            ":phone"    => $request->phone ?? null,
            ":password" => Utils::hash($request->password)
        ];

        $obj->returnId = true;

        $result = Methods::save($obj);

        // Aquí personalizamos el mensaje final
        if ($result["error"] === false) {
            return [
                "error" => false,
                "msg"   => "user_created_successfully",
                "id"    => $result["id"]
            ];
        }

        // Si hubo error, lo devolvemos tal cual
        return $result;
    }
}
