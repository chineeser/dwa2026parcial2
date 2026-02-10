-- =====================================================
-- Base de Datos: Sistema de Registro Operatorio
-- Autor: Luis Alberto Sánchez Herrera
-- Carrera: Ingeniería en Sistemas Computacionales
-- Materia: Desarrollo de Aplicaciones Web
-- Fecha: 2026
-- =====================================================

CREATE DATABASE IF NOT EXISTS ug_2026parcial2_registro_operatorio CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;

USE ug_2026parcial2_registro_operatorio;

-- Tabla principal: notasOperatorias
CREATE TABLE IF NOT EXISTS notasOperatorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombrePaciente VARCHAR(150) NOT NULL,
    identificacionPaciente VARCHAR(20) NOT NULL,
    edad INT NOT NULL,
    sexo ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
    tipoProcedimiento VARCHAR(100) NOT NULL,
    diagnosticoPreoperatorio TEXT,
    diagnosticoPostoperatorio TEXT,
    notaOperatoria TEXT,
    hallazgos TEXT,
    fechaRegistro DATETIME DEFAULT CURRENT_TIMESTAMP,
    fechaActualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    estado TINYINT(1) DEFAULT 1 COMMENT '1=Activo, 0=Inactivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Índices para mejorar rendimiento
CREATE INDEX idx_identificacion ON notasOperatorias(identificacionPaciente);
CREATE INDEX idx_fechaRegistro ON notasOperatorias(fechaRegistro);
CREATE INDEX idx_tipoProcedimiento ON notasOperatorias(tipoProcedimiento);

-- Datos de ejemplo
INSERT INTO notasOperatorias (nombrePaciente, identificacionPaciente, edad, sexo, tipoProcedimiento, diagnosticoPreoperatorio, diagnosticoPostoperatorio, notaOperatoria, hallazgos) VALUES
('Juan Carlos Pérez García', '0912345678', 45, 'Masculino', 'Cirugia menor', 'Hernia inguinal derecha', 'Hernia inguinal directa', 'Procedimiento realizado sin complicaciones bajo anestesia local', 'Saco herniario de 3cm'),
('María Elena Rodríguez', '0923456789', 32, 'Femenino', 'Laparoscopia', 'Colelitiasis', 'Colelitiasis múltiple', 'Colecistectomía laparoscópica exitosa', 'Vesícula con múltiples cálculos'),
('Carlos Alberto Mendoza', '0934567890', 58, 'Masculino', 'Cirugia mayor', 'Apendicitis aguda', 'Apendicitis gangrenosa', 'Apendicectomía de urgencia', 'Apéndice gangrenoso sin perforación');
