"""
Datos de solo lectura para el menú lateral del panel (contadores y
recaudado Premium). Si algo falla, el panel sigue funcionando sin ellos.
"""

from django.conf import settings
from django.db import connection


def _contar(cursor, sql):
    try:
        cursor.execute(sql)
        fila = cursor.fetchone()
        return (fila[0] if fila else 0) or 0
    except Exception:
        return 0


def sidebar_admin(request):
    if not request.session.get("admin_autenticado"):
        return {}

    # Solo es True en la primera página tras iniciar sesión: base_admin.html
    # lo usa para marcar esa pestaña como "autorizada".
    marcar_pestana = request.session.pop("marcar_pestana", False)

    try:
        with connection.cursor() as cursor:
            personas = _contar(cursor, "SELECT COUNT(*) FROM usuario")
            preguntas = _contar(cursor, "SELECT COUNT(*) FROM usuario_preguntas WHERE estado = 'pendiente'")
            denuncias = _contar(cursor, "SELECT COUNT(*) FROM usuario_denuncias WHERE estado = 'pendiente'")
            solicitudes = _contar(cursor, """
                SELECT COUNT(*) FROM intercambios
                WHERE estado_entrega IN ('Pendiente', 'Aceptada', 'En_ruta')
            """)
            recaudado = _contar(cursor, "SELECT COALESCE(SUM(monto), 0) FROM pago_premium WHERE estado = 'exitoso'")
            vigentes = _contar(cursor, """
                SELECT COUNT(*) FROM usuario_premium
                WHERE estado IN ('activo', 'cancelado')
                  AND (fecha_fin IS NULL OR fecha_fin > CURRENT_TIMESTAMP)
            """)
    except Exception:
        return {"marcar_pestana": marcar_pestana}

    base_php = getattr(settings, "SWAPY_PHP_URL", "").replace("index.php/", "")

    return {
        "marcar_pestana": marcar_pestana,
        "php_img_base": base_php + "assets/IMG/" if base_php else "",
        # Respaldo para la barra superior en vistas que no envían "correo"
        # (el contexto de cada vista tiene prioridad sobre este valor).
        "correo": request.session.get("admin_correo"),
        "sb_personas": personas,
        "sb_preguntas": preguntas,
        "sb_denuncias": denuncias,
        "sb_solicitudes": solicitudes,
        "sb_recaudado": f"{int(float(recaudado)):,}".replace(",", "."),
        "sb_vigentes": vigentes,
    }
