// scriptSACAL.js básico

document.addEventListener('DOMContentLoaded', function() {
  const inquiriesList = document.getElementById('inquiriesList');
  const responsePanel = document.getElementById('responsePanel');
  const btnResponder = document.getElementById('btnResponder');
  const btnCancelar = document.getElementById('btnCancelar');

  // Simulación de datos
  const consultas = [
    { id: 1, nombre: 'Juan Pérez', consulta: '¿Cómo puedo cambiar mi contraseña?' },
    { id: 2, nombre: 'Ana López', consulta: 'No puedo acceder a mi cuenta.' }
  ];

  // Renderizar consultas
  consultas.forEach(c => {
    const li = document.createElement('li');
    const btn = document.createElement('button');
    btn.textContent = `${c.nombre}: ${c.consulta}`;
    btn.onclick = () => mostrarConsulta(c);
    li.appendChild(btn);
    inquiriesList.appendChild(li);
  });

  function mostrarConsulta(consulta) {
    document.getElementById('campo_idCliente').textContent = consulta.id;
    document.getElementById('campo_nombre').textContent = consulta.nombre;
    document.getElementById('campo_consulta').textContent = consulta.consulta;
    responsePanel.classList.remove('hidden');
  }

  btnResponder && btnResponder.addEventListener('click', function() {
    alert('Respuesta enviada (simulado)');
    responsePanel.classList.add('hidden');
  });

  btnCancelar && btnCancelar.addEventListener('click', function() {
    responsePanel.classList.add('hidden');
  });
});
