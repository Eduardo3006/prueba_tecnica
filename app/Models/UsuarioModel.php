<?php
namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';

    protected $allowedFields = ['nombre','apellidos','sexo','correo','telefono','tipo_usuario','password','fecha_registro','estatus','password_visible'];
    
    public function obtenerUsuariosConDireccion(){
        return $this->db->table('usuarios u')
            ->select('u.*, d.cp, d.colonia, d.municipio, d.estado')
            ->join('direcciones d', 'd.usuario_id = u.id', 'left')
            ->get()
            ->getResult();
    }
}