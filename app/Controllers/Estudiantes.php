<?php

namespace App\Controllers;

use App\Models\EstudianteModel;



class Estudiantes extends BaseController
{
    protected $estudianteModel;

    public function __construct()
    {
        $this->estudianteModel = new EstudianteModel();
    }

    public function index()
    {
        $data = [
            'titulo' => 'Gestión de Estudiantes',
            'estudiantes' => $this->estudianteModel->findAll()
        ];
        return view('estudiantes/index', $data);
    }

    public function guardar()
    {
        // Obtener datos del POST
        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'email'    => $this->request->getPost('email'),
            'telefono' => $this->request->getPost('telefono'),
            'carrera'  => $this->request->getPost('carrera')
        ];

        if ($this->estudianteModel->insert($data)) {
            return redirect()->to('/estudiantes')->with('success', 'Estudiante guardado correctamente');
        } else {
            return redirect()->back()->with('error', 'Error al guardar el estudiante');
        }
    }

    public function actualizar($id)
    {
        $data = [
            'nombre'   => $this->request->getPost('nombre'),
            'email'    => $this->request->getPost('email'),
            'telefono' => $this->request->getPost('telefono'),
            'carrera'  => $this->request->getPost('carrera')
        ];

        if ($this->estudianteModel->update($id, $data)) {
            return redirect()->to('/estudiantes')->with('success', 'Estudiante actualizado correctamente');
        } else {
            return redirect()->back()->with('error', 'Error al actualizar el estudiante');
        }
    }

    public function eliminar($id)
    {
        if ($this->estudianteModel->delete($id)) {
            return redirect()->to('/estudiantes')->with('success', 'Estudiante eliminado correctamente');
        } else {
            return redirect()->to('/estudiantes')->with('error', 'Error al eliminar el estudiante');
        }
    }
}