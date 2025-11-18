<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Clientes
        $permissionsClientes = [
            'clientes-create',
            'clientes-read',
            'clientes-update',
            'clientes-delete',
        ];

        // Fornecedores
        $permissionsFornecedores = [
            'fornecedores-create',
            'fornecedores-read',
            'fornecedores-update',
            'fornecedores-delete',
        ];

        // Contactos
        $permissionsContactos = [
            'contactos-create',
            'contactos-read',
            'contactos-update',
            'contactos-delete',
        ];

        // Propostas
        $permissionsPropostas = [
            'propostas-create',
            'propostas-read',
            'propostas-update',
            'propostas-delete',
        ];

        // Calendário
        $permissionsCalendario = [
            'calendario-create',
            'calendario-read',
            'calendario-update',
            'calendario-delete',
        ];

        // Encomendas - Clientes
        $permissionsEncomendasClientes = [
            'encomendas-clientes-create',
            'encomendas-clientes-read',
            'encomendas-clientes-update',
            'encomendas-clientes-delete',
        ];

        // Encomendas - Fornecedores
        $permissionsEncomendasFornecedores = [
            'encomendas-fornecedores-create',
            'encomendas-fornecedores-read',
            'encomendas-fornecedores-update',
            'encomendas-fornecedores-delete',
        ];

        // Ordens de Trabalho
        $permissionsOrdensTrabalho = [
            'ordens-trabalho-create',
            'ordens-trabalho-read',
            'ordens-trabalho-update',
            'ordens-trabalho-delete',
        ];

        // Financeiro - Contas Bancárias
        $permissionsContasBancarias = [
            'financeiro-contas-bancarias-create',
            'financeiro-contas-bancarias-read',
            'financeiro-contas-bancarias-update',
            'financeiro-contas-bancarias-delete',
        ];

        // Financeiro - Conta Corrente Clientes
        $permissionsContaCorrenteClientes = [
            'financeiro-conta-corrente-clientes-create',
            'financeiro-conta-corrente-clientes-read',
            'financeiro-conta-corrente-clientes-update',
            'financeiro-conta-corrente-clientes-delete',
        ];

        // Financeiro - Faturas Fornecedores
        $permissionsFaturasFornecedores = [
            'financeiro-faturas-fornecedores-create',
            'financeiro-faturas-fornecedores-read',
            'financeiro-faturas-fornecedores-update',
            'financeiro-faturas-fornecedores-delete',
        ];

        // Arquivo Digital
        $permissionsArquivoDigital = [
            'arquivo-digital-create',
            'arquivo-digital-read',
            'arquivo-digital-update',
            'arquivo-digital-delete',
        ];

        // Gestão de Acessos - Utilizadores
        $permissionsUtilizadores = [
            'gestao-acessos-utilizadores-create',
            'gestao-acessos-utilizadores-read',
            'gestao-acessos-utilizadores-update',
            'gestao-acessos-utilizadores-delete',
        ];

        // Gestão de Acessos - Permissões
        $permissionsPermissoes = [
            'gestao-acessos-permissoes-create',
            'gestao-acessos-permissoes-read',
            'gestao-acessos-permissoes-update',
            'gestao-acessos-permissoes-delete',
        ];

        // Configurações - Entidades - Países
        $permissionsEntidadesPaises = [
            'configuracoes-entidades-paises-create',
            'configuracoes-entidades-paises-read',
            'configuracoes-entidades-paises-update',
            'configuracoes-entidades-paises-delete',
        ];

        // Configurações - Contactos - Funções
        $permissionsContactosFuncoes = [
            'configuracoes-contactos-funcoes-create',
            'configuracoes-contactos-funcoes-read',
            'configuracoes-contactos-funcoes-update',
            'configuracoes-contactos-funcoes-delete',
        ];

        // Configurações - Calendário - Tipos
        $permissionsCalendarioTipos = [
            'configuracoes-calendario-tipos-create',
            'configuracoes-calendario-tipos-read',
            'configuracoes-calendario-tipos-update',
            'configuracoes-calendario-tipos-delete',
        ];

        // Configurações - Calendário - Acções
        $permissionsCalendarioAcoes = [
            'configuracoes-calendario-acoes-create',
            'configuracoes-calendario-acoes-read',
            'configuracoes-calendario-acoes-update',
            'configuracoes-calendario-acoes-delete',
        ];

        // Configurações - Artigos
        $permissionsArtigos = [
            'configuracoes-artigos-create',
            'configuracoes-artigos-read',
            'configuracoes-artigos-update',
            'configuracoes-artigos-delete',
        ];

        // Configurações - Financeiro - IVA
        $permissionsFinanceiroIVA = [
            'configuracoes-financeiro-iva-create',
            'configuracoes-financeiro-iva-read',
            'configuracoes-financeiro-iva-update',
            'configuracoes-financeiro-iva-delete',
        ];

        // Configurações - Logs
        $permissionsLogs = [
            'configuracoes-logs-read',
        ];

        // Empresa
        $permissionsEmpresa = [
            'empresa-read',
            'empresa-update',
        ];

        // Juntar todas as permissões
        $allPermissions = array_merge(
            $permissionsClientes,
            $permissionsFornecedores,
            $permissionsContactos,
            $permissionsPropostas,
            $permissionsCalendario,
            $permissionsEncomendasClientes,
            $permissionsEncomendasFornecedores,
            $permissionsOrdensTrabalho,
            $permissionsContasBancarias,
            $permissionsContaCorrenteClientes,
            $permissionsFaturasFornecedores,
            $permissionsArquivoDigital,
            $permissionsUtilizadores,
            $permissionsPermissoes,
            $permissionsEntidadesPaises,
            $permissionsContactosFuncoes,
            $permissionsCalendarioTipos,
            $permissionsCalendarioAcoes,
            $permissionsArtigos,
            $permissionsFinanceiroIVA,
            $permissionsLogs,
            $permissionsEmpresa
        );

        // Criar as permissões na base de dados
        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Criar alguns roles de exemplo
        $adminRole = Role::firstOrCreate(['name' => 'Administrador']);
        $managerRole = Role::firstOrCreate(['name' => 'Gestor']);
        $userRole = Role::firstOrCreate(['name' => 'Utilizador']);

        // Atribuir permissões aos roles
        $adminRole->givePermissionTo($allPermissions);
        
        $managerRole->givePermissionTo([
            'clientes-read',
            'clientes-update',
            'fornecedores-read',
            'fornecedores-update',
            'contactos-read',
            'contactos-update',
            'propostas-create',
            'propostas-read',
            'propostas-update',
            'calendario-read',
            'calendario-update',
            'encomendas-clientes-read',
            'encomendas-fornecedores-read',
            'financeiro-conta-corrente-clientes-read',
            'financeiro-faturas-fornecedores-read',
            'arquivo-digital-read',
            'gestao-acessos-utilizadores-read',
        ]);

        $userRole->givePermissionTo([
            'clientes-read',
            'fornecedores-read',
            'contactos-read',
            'propostas-read',
            'calendario-read',
            'encomendas-clientes-read',
            'arquivo-digital-read',
        ]);

        $this->command->info('Permissões e roles criados com sucesso!');
    }
}
