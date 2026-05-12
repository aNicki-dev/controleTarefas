<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarefaSeeder extends Seeder
{
    public function run(){

        DB::table('tarefa')->insert([
            ['nomeTarefa' => 'Estudar Laravel', 'descTarefa' => 'Aprender rotas e controllers', 'status' => 'Concluida', 'prioridade' => 'Alta', 'dataVencimento' => '2026-05-20'],
            ['nomeTarefa' => 'Criar banco de dados', 'descTarefa' => 'Configurar MySQL no projeto', 'status' => 'Concluída', 'prioridade' => 'Alta', 'dataVencimento' => '2026-05-15'],
            ['nomeTarefa' => 'Desenvolver tela de login', 'descTarefa' => 'Criar formulário de autenticação', 'status' => 'Em andamento', 'prioridade' => 'Média', 'dataVencimento' => '2026-05-25'],
            ['nomeTarefa' => 'Implementar CRUD', 'descTarefa' => 'Adicionar editar e excluir tarefas', 'status' => 'Em andamento', 'prioridade' => 'Alta', 'dataVencimento' => '2026-05-22'],
            ['nomeTarefa' => 'Testar aplicação', 'descTarefa' => 'Verificar erros e corrigir bugs', 'status' => 'Pendente', 'prioridade' => 'Baixa', 'dataVencimento' => '2026-05-30']
        ]);
    }
}
