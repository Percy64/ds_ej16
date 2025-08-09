<?php
namespace App\Models;

class GatoModel {
    private static $gatos = [
        1 => ['id' => 1, 'nombre' => 'Juan', 'email' => 'juan@mail.com'],
        2 => ['id' => 2, 'nombre' => 'Ana', 'email' => 'ana@mail.com']
    ];

    public function obtenerTodos() {
        return self::$gatos;
    }

    public function obtenerPorId($id) {
        return self::$gatos[$id] ?? null;
    }

    public function agregar($data) {
        $id = max(array_keys(self::$gatos)) + 1;
        self::$gatos[$id] = ['id' => $id, 'nombre' => $data['nombre'], 'email' => $data['email']];
    }

    public function actualizar($id, $data) {
        if (isset(self::$gatos[$id])) {
            self::$gatos[$id]['nombre'] = $data['nombre'];
            self::$gatos[$id]['email'] = $data['email'];
        }
    }

    public function eliminar($id) {
        unset(self::$gatos[$id]);
    }
}
