<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bem-vindo ao SDA</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; color: #1e293b; }
    .wrapper { max-width: 600px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
    .header { background: linear-gradient(135deg, #00195d, #2267fa); padding: 40px 32px; text-align: center; }
    .header h1 { color: #ffffff; font-size: 32px; font-weight: 800; letter-spacing: 3px; }
    .header p { color: #bfdbfe; font-size: 14px; margin-top: 6px; }
    .body { padding: 36px 32px; }
    .saudacao { font-size: 18px; font-weight: 600; color: #0f172a; margin-bottom: 16px; }
    .texto { font-size: 14px; color: #475569; line-height: 1.7; margin-bottom: 24px; }
    .card-credenciais { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px; margin-bottom: 28px; }
    .card-credenciais h3 { font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 16px; }
    .credencial { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
    .credencial:last-child { margin-bottom: 0; }
    .credencial-icon { width: 36px; height: 36px; background: #eff6ff; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
    .credencial-info label { display: block; font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.06em; }
    .credencial-info span { font-size: 15px; color: #0f172a; font-weight: 600; font-family: monospace; }
    .aviso { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; padding: 14px 16px; font-size: 13px; color: #9a3412; margin-bottom: 28px; }
    .btn-acesso { display: block; width: fit-content; margin: 0 auto 28px; background: #2563eb; color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-size: 15px; font-weight: 700; text-align: center; }
    .passos { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 20px 24px; margin-bottom: 28px; }
    .passos h3 { font-size: 13px; font-weight: 700; color: #166534; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 14px; }
    .passo { display: flex; gap: 12px; align-items: flex-start; margin-bottom: 10px; font-size: 13px; color: #15803d; }
    .passo-num { width: 22px; height: 22px; background: #16a34a; color: #fff; border-radius: 50%; font-size: 11px; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px; }
    .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 32px; text-align: center; font-size: 12px; color: #94a3b8; }
    .footer strong { color: #64748b; }
  </style>
</head>
<body>
  <div class="wrapper">

    <div class="header">
      <h1>SDA</h1>
      <p>Sistema de Direitos Autorais — Editora SENAC</p>
    </div>

    <div class="body">
      <p class="saudacao">Olá, {{ $autor->nome }}! 👋</p>

      <p class="texto">
        Seu cadastro como autor foi realizado com sucesso no
        <strong>Sistema de Direitos Autorais (SDA)</strong> da Editora SENAC.
        Abaixo estão seus dados de acesso:
      </p>

      <div class="card-credenciais">
        <h3>🔐 Seus dados de acesso</h3>

        <div class="credencial">
          <div class="credencial-icon">📧</div>
          <div class="credencial-info">
            <label>E-mail</label>
            <span>{{ $autor->email }}</span>
          </div>
        </div>

        <div class="credencial">
          <div class="credencial-icon">🪪</div>
          <div class="credencial-info">
            <label>CPF/CNPJ (também aceito no login)</label>
            <span>{{ $autor->cpf_cnpj }}</span>
          </div>
        </div>

        <div class="credencial">
          <div class="credencial-icon">🔑</div>
          <div class="credencial-info">
            <label>Senha temporária</label>
            <span>{{ $senhaTemporaria }}</span>
          </div>
        </div>
      </div>

      <div class="aviso">
        ⚠️ Esta é uma <strong>senha temporária</strong>. No seu primeiro acesso,
        o sistema pedirá que você defina uma senha pessoal.
        Não compartilhe esta senha com ninguém.
      </div>

      <a href="{{ $urlSistema }}" class="btn-acesso">
        Acessar o Sistema →
      </a>

      <div class="passos">
        <h3>✅ Como fazer seu primeiro acesso</h3>
        <div class="passo">
          <div class="passo-num">1</div>
          <span>Acesse o sistema pelo botão acima ou pelo endereço: <strong>{{ $urlSistema }}</strong></span>
        </div>
        <div class="passo">
          <div class="passo-num">2</div>
          <span>Informe seu e-mail ou CPF/CNPJ e a senha temporária acima</span>
        </div>
        <div class="passo">
          <div class="passo-num">3</div>
          <span>O sistema pedirá que você crie uma senha pessoal</span>
        </div>
        <div class="passo">
          <div class="passo-num">4</div>
          <span>Pronto! Você terá acesso às suas obras e contratos</span>
        </div>
      </div>

      <p class="texto">
        Em caso de dúvidas, entre em contato com a equipe da Editora SENAC.<br>
        Este é um e-mail automático, por favor não responda.
      </p>
    </div>

    <div class="footer">
      <strong>SDA — Sistema de Direitos Autorais</strong><br>
      Editora SENAC · {{ date('Y') }}<br>
      Este e-mail foi gerado automaticamente pelo sistema.
    </div>

  </div>
</body>
</html>