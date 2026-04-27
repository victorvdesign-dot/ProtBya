<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsuarioController extends Controller
{
    /**
     * Display a listing of usuarios with filters and pagination
     */
    public function index(Request $request)
    {
        try {
            $query = Usuario::query();

            // Filtro por nível
            if ($request->has('nivel') && !empty($request->nivel)) {
                $query->where('nivel', $request->nivel);
            }

            // Filtro por setor
            if ($request->has('setor') && !empty($request->setor)) {
                $query->where('setor', 'like', "%{$request->setor}%");
            }

            // Busca por nome, email ou cargo
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('cargo', 'like', "%{$search}%");
                });
            }

            // Ordenação
            $orderBy = $request->get('order_by', 'nome');
            $orderDir = $request->get('order_dir', 'asc');
            $query->orderBy($orderBy, $orderDir);

            // Paginação
            $perPage = $request->get('per_page', 15);
            $usuarios = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $usuarios,
                'message' => 'Usuários recuperados com sucesso'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar usuários',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created usuario
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios,email',
            'cargo' => 'required|string|max:255',
            'setor' => 'required|string|max:255',
            'nivel' => 'required|in:admin,usuario,gestor',
            'password' => 'required|string|min:6'
        ], [
            'nome.required' => 'O nome é obrigatório',
            'email.required' => 'O email é obrigatório',
            'email.unique' => 'Este email já está cadastrado',
            'nivel.in' => 'Nível deve ser admin, usuario ou gestor',
            'password.min' => 'A senha deve ter no mínimo 6 caracteres'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Criação do usuário
            $usuario = Usuario::create([
                'nome' => $request->nome,
                'email' => $request->email,
                'cargo' => $request->cargo,
                'setor' => $request->setor,
                'nivel' => $request->nivel,
                'password' => Hash::make($request->password)
            ]);

            return response()->json([
                'success' => true,
                'data' => $usuario,
                'message' => 'Usuário criado com sucesso!'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar usuário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified usuario
     */
    public function show($id)
    {
        try {
            $usuario = Usuario::with('protocolos')->find($id);

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $usuario,
                'message' => 'Usuário recuperado com sucesso'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar usuário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified usuario
     */
    public function update(Request $request, $id)
    {
        try {
            $usuario = Usuario::find($id);

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            // Validação dos dados
            $validator = Validator::make($request->all(), [
                'nome' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:usuarios,email,' . $id,
                'cargo' => 'sometimes|string|max:255',
                'setor' => 'sometimes|string|max:255',
                'nivel' => 'sometimes|in:admin,usuario,gestor',
                'password' => 'sometimes|string|min:6'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Preparar dados para atualização
            $data = $request->only(['nome', 'email', 'cargo', 'setor', 'nivel']);
            
            if ($request->has('password') && !empty($request->password)) {
                $data['password'] = Hash::make($request->password);
            }

            $usuario->update($data);

            return response()->json([
                'success' => true,
                'data' => $usuario->fresh(),
                'message' => 'Usuário atualizado com sucesso!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar usuário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified usuario
     */
    public function destroy($id)
    {
        try {
            $usuario = Usuario::find($id);

            if (!$usuario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            // Verificar se possui protocolos associados
            if ($usuario->protocolos()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não é possível excluir usuário com protocolos associados.'
                ], 422);
            }

            $usuario->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuário excluído com sucesso!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir usuário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update current user profile
     */
    public function updateProfile(Request $request)
    {
        try {
            $usuario = $request->user();

            $validator = Validator::make($request->all(), [
                'nome' => 'sometimes|string|max:255',
                'email' => 'sometimes|email|unique:usuarios,email,' . $usuario->id,
                'cargo' => 'sometimes|string|max:255',
                'setor' => 'sometimes|string|max:255',
                'current_password' => 'required_with:new_password|string',
                'new_password' => 'nullable|string|min:6|confirmed'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            // Verificar senha atual se estiver trocando a senha
            if ($request->filled('new_password')) {
                if (!Hash::check($request->current_password, $usuario->password)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Senha atual incorreta'
                    ], 422);
                }
                
                $usuario->password = Hash::make($request->new_password);
            }

            $usuario->fill($request->only(['nome', 'email', 'cargo', 'setor']));
            $usuario->save();

            return response()->json([
                'success' => true,
                'data' => $usuario->fresh(),
                'message' => 'Perfil atualizado com sucesso!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar perfil',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}