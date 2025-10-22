<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
  {{-- <link rel="stylesheet" href="{{ public_path('css/documento.css') }}" media="all"> --}}


  <style>
    {!! file_get_contents(public_path('css/documento.css')) !!}
  </style>

  
</head>

<body>
    <header>
      <div class="profile-container">
        <img src={{ public_path('assets/vector-bolinhas.svg') }} alt="bolinhas" class="vector-bolinhas">    
        <img src={{ public_path('assets/profile_student.jpg') }}  alt="perfil-candidato" class="profile_student">
      </div>
      <div class="title-container">
        <div class="titulo-page-header" >
          <span>FICHA DE INSCRIÇÃO</span>
          <strong>PROCESSO DE ADMISSÃO {{{ $admissao->processoAdmissao->nu_ano_letivo}}}</span></strong>          
        </div>

        <H1 class="nome-canditado-page-header">{{ strtoupper($admissao -> nm_aluno) }}</H1>

        <div style="display: flex; flex-direction: column;">
          <span><strong>INSCRIÇÃO: </strong>{{( $admissao -> nu_ficha > 0 ? str_pad($admissao -> nu_ficha, 6, "0", STR_PAD_LEFT) : "" ) }}</span>
          <span><strong>RA: </strong>{{ $admissao -> nu_ra }}</span>
        </div>
      </div>
      {{-- <img src="{{ public_path('assets/vector-infitity.svg') }}" alt="bernoulli-logo" class="bernoulli-logo"> --}}
    </header>
{{-- 
    <section class="subscription-data">
      <div class="school-line">
        <h3>UNIDADE BERNOULLI CIDADE JARDIM</h3>
        <img src="file://{{ public_path('assets/colegios-webp/cidade-jardim.webp') }}" alt="school">
      </div>
      <div class="data-container">
        <h3>DADOS DO ESTUDANTE</h3>
        <article class="tables-container">
          <table>
            <tr>
              <td>
                <strong>CPF do(a) candidato(a):</strong><br>
                <span>{{ $admissao -> nu_cpf }}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Sexo:</strong><br>
                <span>
                    {{ $admissao -> in_sexo == 'M' ? 'Masculino' : ($admissao -> in_sexo == 'F' ? 'Feminino' : '') }}
                </span>
              </td>
            </tr>

            <tr>
              <td>
                  <strong>Período / Ano / Série / Curso em {{ $admissao -> processoAdmissao -> nu_ano_letivo - 1 }}:</strong><br>
                  <span>{{$admissao -> serieAtual -> ds_serie}}</span>
              </td>
            </tr>    

            <tr>  
              <td>
                  <strong>Turno a cursar em {{ $admissao -> processoAdmissao -> nu_ano_letivo }}:</strong><br>
                  <span>{{($admissao -> ds_turno_a_cursar == 'M' ? 'Matutino' : 'Vespertino' ) }}</span>
              </td>
            </tr>

            @if($admissao -> in_necessidade_especial == 'S')
            <tr>
              <td>
                  <strong>Candidato(a) com deficiência (PcD)?</strong><br>
                  <span>{{!empty($admissao -> in_necessidade_especial) && $admissao->in_necessidade_especial == 'S' ? 'SIM' : 'NÃO' }}</span>
              </td>
            </tr>
            @endif
            
          </table>

          <table>
            <tr>
              <td>
                <strong>Data de nascimento:</strong><br>
                <span>{{date('d/m/Y',strtotime($admissao->dt_nascimento))}}</span>
              </td>
            </tr>
            <tr>
              <td>
                <strong>Escola de origem:</strong><br>
                <span>{{$admissao -> ds_escola_origem}}</span>
              </td>
            </tr>
            <tr >
              <td>
                <strong>Período / Ano / Série / Curso em {{ $admissao -> processoAdmissao -> nu_ano_letivo }}:</strong><br>
                <span>{{ $admissao -> periodo_ano_serie_curso ?? '-' }}</span>
              </td>
            </tr>

            @if(!empty($admissao -> in_turno_oposto))
            <tr>
              <td>
                <strong>Deseja optar pelo turno oposto como 2ª opção?</strong><br>
                <span>{{$admissao -> in_turno_oposto == 'S' ? 'Sim' : 'Não' }}</span>
              </td>
            </tr>
            @endif

            @if($admissao -> in_necessidade_especial == 'S')
            <tr>
              <td>
                  <strong>Qual é a condição (PcD)?</strong><br>
                  <span>{{ $admissao -> ds_necessidade_especial }}</span>
              </td>
            </tr>
            @endif
          </table>
        </article>
        <br>        
        <h3>DADOS DO RESPONSÁVEL</h3>
        <article class="tables-container">
          <table>
            <tr>
              <td>
                <strong>CPF do(a) resposável:</strong><br>
                <span>{{ $responsavelFinanceiro -> nu_cpf }}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Data de nascimento:</strong><br>
                <span>{{{date('d/m/Y',strtotime($responsavelFinanceiro->dt_nascimento))}}}</span>                
              </td>
            </tr>

            <tr>
              <td>
                <strong>Grau parentesco:</strong><br>
                <span> {{ '-' }}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Endereço:</strong><br>
                <span>{{$enderecoResidencialRespFinanceiro -> ds_logradouro}}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Complemento:</strong><br>
                <span>{{$enderecoResidencialRespFinanceiro -> ds_complemento}}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Cidade:</strong><br>
                <span>{{$enderecoResidencialRespFinanceiro -> municipio -> NOMEMUNICIPIO}}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Celular do(a) responsável:</strong><br>
                <span>{{($telefoneResidencialRespFinanceiro == null ? "" : $telefoneResidencialRespFinanceiro->nu_telefone)}}</span>
              </td>
            </tr>
          </table>

          <table>
            <tr>
              <td>
                <strong>Nome completo do(a) responsável:</strong><br>
                <span>{{$responsavelFinanceiro -> nm_pessoa}}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Estado civil:</strong><br>
                <span>{{( $estadoCivilResponsavelFinanceiro == null ? "" : $estadoCivilResponsavelFinanceiro->DESCRICAO ) }}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>CEP:</strong><br>
                <span>{{$enderecoResidencialRespFinanceiro -> nu_cep}}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Número:</strong><br>
                <span>{{$enderecoResidencialRespFinanceiro -> nu_logradouro}}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong>Bairro:</strong><br>
                <span>{{$enderecoResidencialRespFinanceiro -> ds_bairro}}</span>
              </td>
            </tr>
            
            <tr>
              <td>
                <strong>Estado:</strong><br>
                <span>{{$enderecoResidencialRespFinanceiro -> cd_estado}}</span>
              </td>
            </tr>

            <tr>
              <td>
                <strong> E-mail do(a) responsável:</strong><br>
                <span>{{$responsavelFinanceiro -> ds_email}}</span>
              </td>
            </tr>
          </table>
        </article>

        <br />
        <br />
        <table>
          <tr>
            <td>
              <h3>BELO HORIZONTE, {{ strtoupper($dataExtenso)}}</h3>
            </td>
          </tr>
        </table> 
      </div>
    </section> --}}

    <footer>
      <div class="footer-container-1">
        <strong>www.bernoulli.com.br</strong>
        <span>1/1</span>
        <img class={{ public_path('assets/bernoulli-logo.svg') }}>
      </div>

      <div class="footer-container-2">
      </div>
    </footer>
</body>