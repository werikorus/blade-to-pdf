<?php

use Illuminate\Support\Facades\Route;
use Barryvdh\Snappy\Facades\SnappyPdf as PDF;
use Carbon\Carbon;

Route::get('/', function () {
        // Processo
  $admissao = (object)[
      'nu_ficha' => 123,
      'processoAdmissao' => (object)[
          'nu_ano_letivo' => 2025,
          'cd_coligada' => 6,
          'in_unidade_opcao_2' => 'S',
          'cd_filial' => 1
      ],
      'serieAtual' => (object)[
          'ds_serie' => '9º Ano'
      ],
      'serieACursar' => (object)[
          'ds_serie' => '1º Ano Ensino Médio'
      ],
      'ds_turno_a_cursar' => 'M',
      'nm_social' => 'Joãozinho',
      'nm_aluno' => 'KAIQUE LUCCA VIANA',
      'nu_ra' => '123456',
      'dt_nascimento' => '2010-05-15',
      'in_sexo' => 'M',
      'ds_escola_origem' => 'Escola Municipal Central',
      'in_necessidade_especial' => 'S',
      'ds_necessidade_especial' => 'Dislexia',
      'in_turno_oposto' => 'S',
      'nm_colaborador' => 'Maria de Souza',
      'nu_cpf_colaborador' => '123.456.789-00',
      'ds_profissao' => 'Engenheira',
      'nu_cpf' => '123.456.789-10',
      'dh_alteracao' => '2025-10-10 15:30:00',
      'ds_usuario_alteracao' => 'admin',
  ];

// Modalidade do curso
  $modalidadeCurso = (object)[
    'ds_modalidade_curso' => 'Regular'
  ];

  // Naturalidade
  $naturalidadeAluno = (object)[
    'NOMEMUNICIPIO' => 'São Paulo',
    'CODETDMUNICIPIO' => 'SP'
  ];

  // Dados do responsável acadêmico
  $responsavelAcademico = (object)[
    'nm_pessoa' => 'Carlos da Silva',
    'ds_profissao' => 'Advogado',
    'ds_email' => 'carlos.silva@email.com',
  ];

  $telefoneCelularRespAcademico = (object)[
      'nu_telefone' => '(11) 91234-5678'
  ];

  $telefoneResidencialRespAcademico = (object)[
      'nu_telefone' => '(11) 3456-7890'
  ];

  // Dados do responsável financeiro
  $responsavelFinanceiro = (object)[
      'nm_pessoa' => 'Paula de Souza',
      'dt_nascimento' => '1980-07-20',
      'nu_cpf' => '987.654.321-00',
      'nu_identidade' => 'MG-12.345.678',
      'ds_orgao_emissor_identidade' => 'SSP',
      'ds_email' => 'paula.souza@email.com',
  ];

  $estadoCivilResponsavelFinanceiro = (object)[
      'DESCRICAO' => 'Casada'
  ];

  $telefoneResidencialRespFinanceiro = (object)[
      'nu_telefone' => '(31) 3456-7890'
  ];

  $telefoneCelularRespFinanceiro = (object)[
      'nu_telefone' => '(31) 91234-5678'
  ];

  // Endereços
  $enderecoResidencialRespFinanceiro = (object)[
      'ds_logradouro' => 'Rua das Flores',
      'nu_logradouro' => '123',
      'ds_complemento' => 'Apto 101',
      'ds_bairro' => 'Centro',
      'municipio' => (object)['NOMEMUNICIPIO' => 'Belo Horizonte'],
      'cd_estado' => 'MG',
      'nu_cep' => '30123-456'
  ];

  $enderecoCobrancaRespFinanceiro = (object)[
      'ds_logradouro' => 'Av. Brasil',
      'nu_logradouro' => '456',
      'ds_complemento' => 'Sala 202',
      'ds_bairro' => 'Savassi',
      'municipio' => (object)['NOMEMUNICIPIO' => 'Belo Horizonte'],
      'cd_estado' => 'MG',
      'nu_cep' => '30123-789'
  ];

  $enderecoComercialRespFinanceiro = (object)[
      'ds_logradouro' => 'Rua do Comércio',
      'nu_logradouro' => '789',
      'ds_complemento' => '',
      'ds_bairro' => 'Funcionários',
      'municipio' => (object)['NOMEMUNICIPIO' => 'Belo Horizonte'],
      'cd_estado' => 'MG',
      'nu_cep' => '30123-000'
  ];

  // Data por extenso
  $dataExtenso = Carbon::now()->locale('pt_BR')->isoFormat('D [de] MMMM [de] YYYY');

  // Outros dados
  $unidadeOpcao2 = 'Colégio Bernoulli - Lourdes';
  $filial = 'Bernoulli Filial BH';
  $cargo = 'Coordenadora';

  //return PDF::loadView('documento')->inline('documento.pdf');

    // Agora é só passar tudo para a view
    return view('documento', compact(
      'admissao', 
      'modalidadeCurso', 
      'naturalidadeAluno',
      'responsavelAcademico',
      'telefoneCelularRespAcademico',
      'telefoneResidencialRespAcademico',
      'responsavelFinanceiro',
      'estadoCivilResponsavelFinanceiro',
      'telefoneResidencialRespFinanceiro',
      'telefoneCelularRespFinanceiro',
      'enderecoResidencialRespFinanceiro',
      'enderecoCobrancaRespFinanceiro',
      'enderecoComercialRespFinanceiro',
      'dataExtenso',
      'unidadeOpcao2',
      'filial',
      'cargo'
    ));
});

Route::get('/gerar-pdf', function () {
  $admissao = (object)[
      'nu_ficha' => 123,
      'processoAdmissao' => (object)[
          'nu_ano_letivo' => 2025,
          'cd_coligada' => 6,
          'in_unidade_opcao_2' => 'S',
          'cd_filial' => 1
      ],
      'serieAtual' => (object)[
          'ds_serie' => '9º Ano'
      ],
      'serieACursar' => (object)[
          'ds_serie' => '1º Ano Ensino Médio'
      ],
      'ds_turno_a_cursar' => 'M',
      'nm_social' => 'Joãozinho',
      'nm_aluno' => 'KAIQUE LUCCA VIANA',
      'nu_ra' => '123456',
      'dt_nascimento' => '2010-05-15',
      'in_sexo' => 'M',
      'ds_escola_origem' => 'Escola Municipal Central',
      'in_necessidade_especial' => 'S',
      'ds_necessidade_especial' => 'Dislexia',
      'in_turno_oposto' => 'S',
      'nm_colaborador' => 'Maria de Souza',
      'nu_cpf_colaborador' => '123.456.789-00',
      'ds_profissao' => 'Engenheira',
      'nu_cpf' => '123.456.789-10',
      'dh_alteracao' => '2025-10-10 15:30:00',
      'ds_usuario_alteracao' => 'admin',
  ];

  $modalidadeCurso = (object)[
    'ds_modalidade_curso' => 'Regular'
  ];

  $naturalidadeAluno = (object)[
    'NOMEMUNICIPIO' => 'São Paulo',
    'CODETDMUNICIPIO' => 'SP'
  ];

  $telefoneResidencialRespAcademico = (object)[
      'nu_telefone' => '(11) 3456-7890'
  ];

  $responsavelFinanceiro = (object)[
      'nm_pessoa' => 'Paula de Souza',
      'dt_nascimento' => '1980-07-20',
      'nu_cpf' => '987.654.321-00',
      'nu_identidade' => 'MG-12.345.678',
      'ds_orgao_emissor_identidade' => 'SSP',
      'ds_email' => 'paula.souza@email.com',
  ];

  $estadoCivilResponsavelFinanceiro = (object)[
      'DESCRICAO' => 'Casada'
  ];

  $telefoneResidencialRespFinanceiro = (object)[
      'nu_telefone' => '(31) 3456-7890'
  ];

  $telefoneCelularRespFinanceiro = (object)[
      'nu_telefone' => '(31) 91234-5678'
  ];

  $enderecoResidencialRespFinanceiro = (object)[
      'ds_logradouro' => 'Rua das Flores',
      'nu_logradouro' => '123',
      'ds_complemento' => 'Apto 101',
      'ds_bairro' => 'Centro',
      'municipio' => (object)['NOMEMUNICIPIO' => 'Belo Horizonte'],
      'cd_estado' => 'MG',
      'nu_cep' => '30123-456'
  ];

  $enderecoCobrancaRespFinanceiro = (object)[
      'ds_logradouro' => 'Av. Brasil',
      'nu_logradouro' => '456',
      'ds_complemento' => 'Sala 202',
      'ds_bairro' => 'Savassi',
      'municipio' => (object)['NOMEMUNICIPIO' => 'Belo Horizonte'],
      'cd_estado' => 'MG',
      'nu_cep' => '30123-789'
  ];

  $enderecoComercialRespFinanceiro = (object)[
      'ds_logradouro' => 'Rua do Comércio',
      'nu_logradouro' => '789',
      'ds_complemento' => '',
      'ds_bairro' => 'Funcionários',
      'municipio' => (object)['NOMEMUNICIPIO' => 'Belo Horizonte'],
      'cd_estado' => 'MG',
      'nu_cep' => '30123-000'
  ];

  $dataExtenso = Carbon::now()->locale('pt_BR')->isoFormat('D [de] MMMM [de] YYYY');

  $unidadeOpcao2 = 'Colégio Bernoulli - Lourdes';
  $filial = 'Bernoulli Filial BH';
  $cargo = 'Coordenadora';

  $data = compact(
    'admissao',
    'modalidadeCurso',
    'naturalidadeAluno',
    'telefoneResidencialRespAcademico',
    'responsavelFinanceiro',  
    'estadoCivilResponsavelFinanceiro',
    'telefoneResidencialRespFinanceiro',
    'telefoneCelularRespFinanceiro',
    'enderecoResidencialRespFinanceiro',
    'enderecoCobrancaRespFinanceiro',
    'enderecoComercialRespFinanceiro',
    'dataExtenso',
    'unidadeOpcao2',
    'filial',
    'cargo',
  );

  return PDF::loadView('documento', $data)->stream('documento.pdf');
});