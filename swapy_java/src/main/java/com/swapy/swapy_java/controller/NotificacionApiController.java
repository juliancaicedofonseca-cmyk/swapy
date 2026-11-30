package com.swapy.swapy_java.controller;

import com.swapy.swapy_java.model.UsuarioDenuncia;
import com.swapy.swapy_java.repository.SolicitudEntregaDetalle;
import com.swapy.swapy_java.service.DenunciaService;
import com.swapy.swapy_java.service.SolicitudEntregaService;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import java.time.LocalDateTime;
import java.util.ArrayList;
import java.util.Comparator;
import java.util.LinkedHashMap;
import java.util.List;
import java.util.Map;

/**
 * Notificaciones del panel de empleado: solicitudes de entrega pendientes
 * sin asignar y denuncias pendientes. Solo lectura.
 */
@RestController
@RequestMapping("/api/empleado/notificaciones")
public class NotificacionApiController {

    private final SolicitudEntregaService solicitudEntregaService;
    private final DenunciaService denunciaService;

    public NotificacionApiController(SolicitudEntregaService solicitudEntregaService,
                                     DenunciaService denunciaService) {
        this.solicitudEntregaService = solicitudEntregaService;
        this.denunciaService = denunciaService;
    }

    @GetMapping
    public ResponseEntity<?> listar() {
        List<Map<String, Object>> items = new ArrayList<>();

        for (SolicitudEntregaDetalle s : solicitudEntregaService.listarPendientesSinAsignar()) {
            String producto = s.getNombreProducto() != null ? s.getNombreProducto() : "Producto";
            String solicitante = s.getNombreSolicitante() != null ? s.getNombreSolicitante() : "Un usuario";
            items.add(item(
                    "sol-" + s.getIdIntercambio(),
                    "solicitud",
                    "Nueva solicitud de entrega",
                    producto + " · solicitada por " + solicitante,
                    s.getCreadoEn(),
                    "solicitudes"));
        }

        for (UsuarioDenuncia d : denunciaService.listarTodas()) {
            if (d.getEstado() != UsuarioDenuncia.Estado.pendiente) {
                continue;
            }
            items.add(item(
                    "den-" + d.getIdDenuncia(),
                    "denuncia",
                    "Nueva denuncia",
                    d.getTipoDenuncia() != null ? d.getTipoDenuncia() : "Denuncia de usuario",
                    d.getFechaCreacion(),
                    "denuncias"));
        }

        items.sort(Comparator.comparing(
                (Map<String, Object> m) -> String.valueOf(m.get("fecha"))).reversed());

        Map<String, Object> respuesta = new LinkedHashMap<>();
        respuesta.put("ok", true);
        respuesta.put("items", items);
        return ResponseEntity.ok(respuesta);
    }

    private Map<String, Object> item(String id, String tipo, String titulo, String detalle,
                                     LocalDateTime fecha, String seccion) {
        Map<String, Object> m = new LinkedHashMap<>();
        m.put("id", id);
        m.put("tipo", tipo);
        m.put("titulo", titulo);
        m.put("detalle", detalle);
        m.put("fecha", fecha != null ? fecha.toString() : "");
        m.put("seccion", seccion);
        return m;
    }
}
