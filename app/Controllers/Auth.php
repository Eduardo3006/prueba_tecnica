<?php
    namespace App\Controllers;

    use App\Models\UsuarioModel;

    class Auth extends BaseController{
        public function index(){
            return view('login');
        }

        public function validar(){
            $model = new UsuarioModel();

            $correo = $this->request->getPost('correo');
            $password = $this->request->getPost('password');

            $usuario = $model->where('correo', $correo)->where('estatus', 'activo')->first();

            if(!$usuario){
                return redirect()->back()->with('error', 'Usuario no encontrado');
            }

            if(!password_verify($password, $usuario['password'])){
                return redirect()->back()->with('error', 'Contraseña incorrecta');
            }

            session()->set([
                'id' => $usuario['id'],
                'nombre' => $usuario['nombre'],
                'rol' => $usuario['tipo_usuario'],
                'logueado' => true
            ]);

            return redirect()->to('/dashboard');
        }

        public function logout(){
            session()->destroy();
            return redirect()->to('/');
        }
    }