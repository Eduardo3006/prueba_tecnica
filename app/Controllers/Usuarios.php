<?php
namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\DireccionModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Usuarios extends BaseController{
    private function validarAcceso($permiso){
        if(!session()->get('logueado')){
            return redirect()->to('/');
        }

        $rol = session('rol');

        $permisos = [
            'Administrativo' => ['ver', 'crear', 'editar', 'eliminar'],
            'Administrativo-Operativo' => ['ver', 'crear'],
            'Operativo' => ['ver']
        ];

        if(!in_array($permiso, $permisos[$rol] ?? [])){
            return redirect()->to('/dashboard')->with('error', 'No tienes permisos');
        }

        return null;
    }

    public function index(){
        if($res = $this->validarAcceso('ver')) return $res;

        $model = new UsuarioModel();
        $data['usuarios'] = $model->obtenerUsuariosConDireccion();

        return view('usuarios/listado', $data);
    }

    public function crear(){
        if($res = $this->validarAcceso('crear')) return $res;

        return view('usuarios/formulario');
    }

    public function guardar(){
        if($res = $this->validarAcceso('crear')) return $res;

        $usuarioModel = new UsuarioModel();
        $direccionModel = new DireccionModel();

        $correo = $this->request->getPost('correo');

        if($usuarioModel->where('correo', $correo)->first()){
            return redirect()->back()->withInput()->with('error', 'El usuario '.$correo.' ya existe');
        }

        $passwordPlano = $this->generarPassword();

        $usuarioData = [
            'nombre' => $this->request->getPost('nombre'),
            'apellidos' => $this->request->getPost('apellidos'),
            'sexo' => $this->request->getPost('sexo'),
            'correo' => $correo,
            'telefono' => $this->request->getPost('telefono'),
            'tipo_usuario' => $this->request->getPost('tipo_usuario'),
            'password' => password_hash($passwordPlano, PASSWORD_DEFAULT),
            'fecha_registro' => date('Y-m-d H:i:s'),
            'estatus' => 'activo',
            'password_visible' => $passwordPlano
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        $usuarioModel->save($usuarioData);
        $usuario_id = $usuarioModel->getInsertID();

        $direccionData = [
            'usuario_id' => $usuario_id,
            'cp' => $this->request->getPost('cp'),
            'colonia' => $this->request->getPost('colonia'),
            'municipio' => $this->request->getPost('municipio'),
            'estado' => $this->request->getPost('estado'),
        ];

        $direccionModel->save($direccionData);

        $db->transComplete();

        return redirect()->to('/usuarios')->with('success', 'Usuario '.$correo.' Password: '.$passwordPlano);
    }

    public function editar($id){
        if($res = $this->validarAcceso('editar')) return $res;

        $db = \Config\Database::connect();

        $data['usuario'] = $db->table('usuarios u')
            ->select('u.*, d.id as direccion_id, d.cp, d.colonia, d.municipio, d.estado')
            ->join('direcciones d', 'd.usuario_id = u.id', 'left')
            ->where('u.id', $id)
            ->get()
            ->getRow();

        return view('usuarios/editar', $data);
    }

    public function actualizar($id){
        if($res = $this->validarAcceso('editar')) return $res;

        $usuarioModel = new UsuarioModel();
        $direccionModel = new DireccionModel();

        $correo = $this->request->getPost('correo');

        $existe = $usuarioModel->where('correo', $correo)->where('id !=', $id)->first();

        if($existe){
            return redirect()->back()->withInput()->with('error', 'El correo ya existe');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $dataUpdate = [
            'nombre' => $this->request->getPost('nombre'),
            'apellidos' => $this->request->getPost('apellidos'),
            'sexo' => $this->request->getPost('sexo'),
            'correo' => $correo,
            'telefono' => $this->request->getPost('telefono'),
            'tipo_usuario' => $this->request->getPost('tipo_usuario'),
        ];

        $reset = $this->request->getPost('reset_password');

        if($reset){
            $nuevaPassword = $this->generarPassword();

            $dataUpdate['password'] = password_hash($nuevaPassword, PASSWORD_DEFAULT);
            $dataUpdate['password_visible'] = $nuevaPassword; // opcional
        }

        $usuarioModel->update($id, $dataUpdate);
        $direccion = $direccionModel->where('usuario_id', $id)->first();

        $cp = $this->request->getPost('cp');
        $colonia = $this->request->getPost('colonia');
        $municipio = $this->request->getPost('municipio');
        $estado = $this->request->getPost('estado');
        
        if($direccion && ($direccion['cp'] != $cp || $direccion['colonia'] != $colonia || $direccion['municipio'] != $municipio || $direccion['estado'] != $estado)){
            $direccionModel->update($direccion['id'], [
                'cp' => $cp,
                'colonia' => $colonia,
                'municipio' => $municipio,
                'estado' => $estado,
            ]);
        }

        $db->transComplete();

        $mensaje = 'Usuario actualizado correctamente';

        if($reset){
            $mensaje .= ' | Nueva contraseña: '.$nuevaPassword;
        }

        return redirect()->to('/usuarios')->with('success', $mensaje);
    }

    public function eliminar($id){
        if($res = $this->validarAcceso('eliminar')) return $res;

        $model = new UsuarioModel();
        $model->update($id, ['estatus' => 'inactivo']);

        return redirect()->to('/usuarios')->with('success', 'Usuario eliminado correctamente');
    }

    private function generarPassword(){
        $mayuscula = chr(rand(65, 90));
        $especial = '@#$%&*';
        $numero = rand(0, 9);
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $resto = '';

        for($i = 0; $i < 5; $i++){
            $resto .= $chars[rand(0, strlen($chars) - 1)];
        }

        $password = $mayuscula . $numero . $especial[rand(0, strlen($especial) - 1)] . $resto;

        return str_shuffle($password);
    }

    public function exportarExcel(){
        $model = new UsuarioModel();
        $usuarios = $model->obtenerUsuariosConDireccion();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Nombre');
        $sheet->setCellValue('C1', 'Apellidos');
        $sheet->setCellValue('D1', 'Correo');
        $sheet->setCellValue('E1', 'Teléfono');
        $sheet->setCellValue('F1', 'Tipo Usuario');
        $sheet->setCellValue('G1', 'CP');
        $sheet->setCellValue('H1', 'Colonia');
        $sheet->setCellValue('I1', 'Municipio');
        $sheet->setCellValue('J1', 'Estado');
        $sheet->setCellValue('K1', 'Estatus');

        $row = 2;

        foreach($usuarios as $u){
            $sheet->setCellValue('A'.$row, $u->id);
            $sheet->setCellValue('B'.$row, $u->nombre);
            $sheet->setCellValue('C'.$row, $u->apellidos);
            $sheet->setCellValue('D'.$row, $u->correo);
            $sheet->setCellValue('E'.$row, $u->telefono);
            $sheet->setCellValue('F'.$row, $u->tipo_usuario);
            $sheet->setCellValue('G'.$row, $u->cp);
            $sheet->setCellValue('H'.$row, $u->colonia);
            $sheet->setCellValue('I'.$row, $u->municipio);
            $sheet->setCellValue('J'.$row, $u->estado);
            $sheet->setCellValue('K'.$row, $u->estatus);
            $row++;
        }

        $filename = "usuarios.xlsx";

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=".$filename);
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}