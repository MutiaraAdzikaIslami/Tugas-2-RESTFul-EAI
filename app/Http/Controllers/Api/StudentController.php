<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    // 1. GET ALL STUDENTS
    public function index()
    {
        $students = Student::all();
        return response()->json([
            'status' => 'Success',
            'message' => 'List data mahasiswa',
            'data' => $students
        ], 200);
    }

    // 2. STORE NEW STUDENT (Create)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
            'nim' => 'required|unique:students',
            'fakultas' => 'required',
            'jurusan' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Student::create($request->all());
        return response()->json([
            'status' => 'Success',
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data' => $student
        ], 201);
    }

    // 3. GET STUDENT BY ID (Show)
    public function show($id)
    {
        $student = Student::find($id);
        if ($student) {
            return response()->json([
                'status' => 'Success',
                'message' => 'Detail data mahasiswa',
                'data' => $student
            ], 200);
        }

        return response()->json([
            'status' => 'Not Found',
            'message' => 'Data mahasiswa tidak ditemukan'
        ], 404);
    }

    // 4. UPDATE STUDENT
    public function update(Request $request, $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json([
                'status' => 'Not Found',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $student->update($request->all());
        return response()->json([
            'status' => 'Success',
            'message' => 'Data mahasiswa berhasil diupdate',
            'data' => $student
        ], 200);
    }

    // 5. DELETE STUDENT
    public function destroy($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json([
                'status' => 'Not Found',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $student->delete();
        return response()->json([
            'status' => 'Success',
            'message' => 'Data mahasiswa berhasil dihapus'
        ], 200);
    }
}
