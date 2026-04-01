-- Base de datos: `warnmex`

CREATE TABLE alertas (
	id bigint(20) NOT NULL,
	tipo_alerta_id tinyint(3) UNSIGNED NOT NULL,
	estado_alerta_id tinyint(3) UNSIGNED NOT NULL,
	mantenimiento_id bigint(20) NOT NULL,
	descripcion varchar(255) NOT NULL,
	fecha_vencimiento date NOT NULL,
	leida tinyint(1) NOT NULL DEFAULT 0,
	pospuesta_hasta date DEFAULT NULL,
	fecha_creacion timestamp NOT NULL DEFAULT current_timestamp(),
	PRIMARY KEY (id),
	FOREIGN KEY (tipo_alerta_id) REFERENCES estado_alerta(id),
	FOREIGN KEY (estado_alerta_id) REFERENCES estado_alerta(id),
	FOREIGN KEY (mantenimiento_id) REFERENCES mantenimientos(id)
);

CREATE TABLE canal_sac (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE capacitaciones_solicitud (
	id bigint(20) NOT NULL,
	contacto_id bigint(20) NOT NULL,
	tipo_capacitacion_id smallint(5) UNSIGNED NOT NULL,
	estado_capacitacion_id tinyint(3) UNSIGNED NOT NULL,
	fecha date NOT NULL,
	fecha_solicitud timestamp NOT NULL DEFAULT current_timestamp(),
	observaciones text DEFAULT NULL,
	PRIMARY KEY (id),
	FOREIGN KEY (contacto_id) REFERENCES contacto_solicitante(id),
	FOREIGN KEY (tipo_capacitacion_id) REFERENCES tipo_capacitacion(id),
	FOREIGN KEY (estado_capacitacion_id) REFERENCES estado_capacitacion(id)
);

CREATE TABLE categoriaproducto (
	IDCategoria int(11) NOT NULL,
	NombreCategoria varchar(100) NOT NULL,
	Descripcion varchar(255) DEFAULT NULL,
	PRIMARY KEY (IDCategoria),
	UNIQUE (NombreCategoria)
);

CREATE TABLE contacto_solicitante (
	id bigint(20) NOT NULL,
	id_usuario int(11) DEFAULT NULL,
	empresa varchar(120) NOT NULL,
	nombre varchar(80) NOT NULL,
	apellido_paterno varchar(80) NOT NULL,
	apellido_materno varchar(80) NOT NULL,
	email varchar(120) NOT NULL,
	telefono varchar(15) NOT NULL,
	PRIMARY KEY (id),
	FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

CREATE TABLE cotizacion (
	IDCotizacion bigint(20) NOT NULL,
	IDEmpresa int(11) NOT NULL,
	id_usuario int(11) DEFAULT NULL,
	estado_cotizacion_id tinyint(3) UNSIGNED NOT NULL,
	fecha_cotizacion timestamp NOT NULL DEFAULT current_timestamp(),
	PRIMARY KEY (IDCotizacion),
	FOREIGN KEY (IDEmpresa) REFERENCES empresa(IDEmpresa),
	FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
	FOREIGN KEY (estado_cotizacion_id) REFERENCES estado_cotizacion(id)
);

CREATE TABLE cotizaciondetalle (
	IDDetalle bigint(20) NOT NULL,
	IDCotizacion bigint(20) NOT NULL,
	IDProducto int(11) NOT NULL,
	cantidad int(11) NOT NULL,
	precio_unitario decimal(10,2) NOT NULL,
	PRIMARY KEY (IDDetalle),
	UNIQUE (IDCotizacion, IDProducto),
	FOREIGN KEY (IDCotizacion) REFERENCES cotizacion(IDCotizacion) ON DELETE CASCADE,
	FOREIGN KEY (IDProducto) REFERENCES producto(IDProducto)
);

CREATE TABLE empresa (
	IDEmpresa int(11) NOT NULL,
	Nombre varchar(120) NOT NULL,
	Activa tinyint(1) NOT NULL DEFAULT 1,
	PRIMARY KEY (IDEmpresa),
	UNIQUE (Nombre)
);

CREATE TABLE estado_alerta (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE estado_capacitacion (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE estado_cotizacion (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE estado_cuenta (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(80) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE estado_mantenimiento (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE estado_sac (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE estado_servicio (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE login_intentos (
	id int(10) NOT NULL,
	email varchar(120) NOT NULL,
	ip_address varchar(45) NOT NULL,
	intentos int(11) NOT NULL DEFAULT 0,
	bloqueado_hasta datetime DEFAULT NULL,
	ultimo_intento timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (id),
	UNIQUE (email, ip_address)
);

CREATE TABLE mantenimientos (
	id bigint(20) NOT NULL,
	extintor_id int(11) NOT NULL,
	estado_mantenimiento_id tinyint(3) UNSIGNED NOT NULL,
	fecha_programada date NOT NULL,
	fecha_realizada date DEFAULT NULL,
	observaciones text DEFAULT NULL,
	PRIMARY KEY (id),
	FOREIGN KEY (extintor_id) REFERENCES producto(IDProducto),
	FOREIGN KEY (estado_mantenimiento_id) REFERENCES estado_mantenimiento(id)
);

CREATE TABLE producto (
	IDProducto int(11) NOT NULL,
	IDCategoria int(11) NOT NULL,
	NombreProducto varchar(100) NOT NULL,
	Descripcion text DEFAULT NULL,
	Cantidad int(11) NOT NULL DEFAULT 0,
	Precio decimal(10,2) NOT NULL,
	Imagen varchar(255) DEFAULT NULL,
	FechaCreacion timestamp NOT NULL DEFAULT current_timestamp(),
	FechaActualizacion timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (IDProducto),
	UNIQUE (IDCategoria, NombreProducto),
	FOREIGN KEY (IDCategoria) REFERENCES categoriaproducto(IDCategoria)
);

CREATE TABLE remitente_tipo (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(20) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE sac_consultas (
	id bigint(20) NOT NULL,
	cliente_id int(11) DEFAULT NULL,
	usuario_atendedor int(11) DEFAULT NULL,
	estado_sac_id tinyint(3) UNSIGNED NOT NULL,
	canal_sac_id tinyint(3) UNSIGNED NOT NULL,
	asunto varchar(180) DEFAULT NULL,
	fecha_hora datetime NOT NULL DEFAULT current_timestamp(),
	fecha_cierre datetime DEFAULT NULL,
	PRIMARY KEY (id),
	FOREIGN KEY (cliente_id) REFERENCES usuarios(id),
	FOREIGN KEY (usuario_atendedor) REFERENCES usuarios(id),
	FOREIGN KEY (estado_sac_id) REFERENCES estado_sac(id),
	FOREIGN KEY (canal_sac_id) REFERENCES canal_sac(id)
);

CREATE TABLE sac_mensajes (
	id bigint(20) NOT NULL,
	consulta_id bigint(20) NOT NULL,
	remitente_id int(11) NOT NULL,
	remitente_tipo_id tinyint(3) UNSIGNED NOT NULL,
	mensaje text NOT NULL,
	fecha_mensaje datetime NOT NULL DEFAULT current_timestamp(),
	leido tinyint(1) NOT NULL DEFAULT 0,
	PRIMARY KEY (id),
	FOREIGN KEY (consulta_id) REFERENCES sac_consultas(id) ON DELETE CASCADE,
	FOREIGN KEY (remitente_tipo_id) REFERENCES remitente_tipo(id),
	FOREIGN KEY (remitente_id) REFERENCES usuarios(id)
);

CREATE TABLE servicios_solicitud (
	id bigint(20) NOT NULL,
	contacto_id bigint(20) NOT NULL,
	tipo_servicio_id smallint(5) UNSIGNED NOT NULL,
	estado_servicio_id tinyint(3) UNSIGNED NOT NULL,
	responsable int(11) DEFAULT NULL,
	fecha_requerida date NOT NULL,
	fecha_solicitud timestamp NOT NULL DEFAULT current_timestamp(),
	fecha_finalizacion datetime DEFAULT NULL,
	observaciones text DEFAULT NULL,
	PRIMARY KEY (id),
	FOREIGN KEY (contacto_id) REFERENCES contacto_solicitante(id),
	FOREIGN KEY (tipo_servicio_id) REFERENCES tipo_servicio(id),
	FOREIGN KEY (estado_servicio_id) REFERENCES estado_servicio(id),
	FOREIGN KEY (responsable) REFERENCES usuarios(id)
);

CREATE TABLE tipo_alerta (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(30) NOT NULL,
	descripcion varchar(100) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE tipo_capacitacion (
	id smallint(5) UNSIGNED NOT NULL,
	nombre varchar(150) NOT NULL,
	precio decimal(10,2) NOT NULL DEFAULT 0.00,
	PRIMARY KEY (id),
	UNIQUE (nombre)
);

CREATE TABLE tipo_servicio (
	id smallint(5) UNSIGNED NOT NULL,
	nombre varchar(150) NOT NULL,
	precio decimal(10,2) NOT NULL DEFAULT 0.00,
	PRIMARY KEY (id),
	UNIQUE (nombre)
);

CREATE TABLE tipo_usuario (
	id tinyint(3) UNSIGNED NOT NULL,
	clave varchar(10) NOT NULL,
	descripcion varchar(80) NOT NULL,
	PRIMARY KEY (id),
	UNIQUE (clave)
);

CREATE TABLE usuarios (
	id int(11) NOT NULL,
	IDEmpresa int(11) NOT NULL,
	nombre varchar(80) NOT NULL,
	apellido_paterno varchar(80) NOT NULL,
	apellido_materno varchar(80) NOT NULL,
	email varchar(120) NOT NULL,
	telefono varchar(15) NOT NULL,
	contrasena_hash varchar(255) NOT NULL,
	tipo_usuario_id tinyint(3) UNSIGNED NOT NULL,
	estado_cuenta_id tinyint(3) UNSIGNED NOT NULL,
	fecha_registro timestamp NOT NULL DEFAULT current_timestamp(),
	fecha_actualizacion timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
	PRIMARY KEY (id),
	UNIQUE (email),
	FOREIGN KEY (IDEmpresa) REFERENCES empresa(IDEmpresa),
	FOREIGN KEY (tipo_usuario_id) REFERENCES tipo_usuario(id),
	FOREIGN KEY (estado_cuenta_id) REFERENCES estado_cuenta(id)
);
