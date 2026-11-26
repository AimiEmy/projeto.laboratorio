// Etapa 1 -- JavaScript minimo (confirmacoes de exclusao).
document.addEventListener('submit', function (evento) {
  const formulario = evento.target;
  if (!(formulario instanceof HTMLFormElement)) {
    return;
  }
  if (formulario.dataset.confirmar && !window.confirm(formulario.dataset.confirmar)) {
    evento.preventDefault();
  }
});

//Arrastar sessoes na grade (Etapas 4.3/5): usa o mesmo salvar.php das edicoes.
function somarMinutos(hhmm, minutos) {
  const partes = hhmm.split(':').map(Number);
  const total = (partes[0] * 60) + partes[1] + minutos;
  const horas = String(Math.floor(total / 60) % 24).padStart(2, '0');
  const mins = String(total % 60).padStart(2, '0');
  return horas + ':' + mins;
}

document.addEventListener('dragstart', function (evento) {
  const item = evento.target.closest('[data-sessao-id]');
  if (!item || !evento.dataTransfer) {
    return;
  }
  evento.dataTransfer.setData('text/plain', JSON.stringify({
    id: item.dataset.sessaoId,
    materiaId: item.dataset.materiaId,
    duracao: Number(item.dataset.duracao)
  }));
  evento.dataTransfer.effectAllowed = 'move';
});

document.addEventListener('dragover', function (evento) {
  const celula = evento.target.closest('.grade__celula');
  if (!celula) {
    return;
  }
  evento.preventDefault();
  celula.classList.add('grade__celula--alvo');
});

document.addEventListener('dragleave', function (evento) {
  const celula = evento.target.closest('.grade__celula');
  if (celula) {
    celula.classList.remove('grade__celula--alvo');
  }
});

document.addEventListener('drop', async function (evento) {
  const celula = evento.target.closest('.grade__celula');
  if (!celula || !evento.dataTransfer) {
    return;
  }
  evento.preventDefault();
  celula.classList.remove('grade__celula--alvo');

  let dados;
  try {
    dados = JSON.parse(evento.dataTransfer.getData('text/plain'));
  } catch (erro) {
    return;
  }

  const grade = celula.closest('.grade');
  if (!grade || !grade.dataset.salvarUrl) {
    return;
  }

  const inicio = celula.dataset.hora;
  const corpo = new URLSearchParams({
    id: dados.id,
    materia_id: dados.materiaId,
    dia_semana: celula.dataset.dia,
    hora_inicio: inicio,
    hora_fim: somarMinutos(inicio, dados.duracao)
  });

  try {
    const resposta = await fetch(grade.dataset.salvarUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
      },
      body: corpo.toString()
    });

    if (resposta.ok) {
      window.location.reload();
      return;
    }

    const resultado = await resposta.json();
    window.alert(resultado.erro || 'Movimento inválido.');
  } catch (erro) {
    window.alert('Não foi possível mover a sessão.');
  }
});
