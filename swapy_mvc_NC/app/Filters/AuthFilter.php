<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Protege las rutas privadas: si no hay sesión iniciada (o el rol no
 * corresponde) se corta la petición antes de llegar al controlador/vista.
 * Además evita que el navegador guarde en caché las páginas privadas, para
 * que tras cerrar sesión no se puedan ver con "Atrás" ni pegando la URL.
 */
class AuthFilter implements FilterInterface
{
    /** Rol requerido (en minúsculas). null = cualquier usuario con sesión. */
    protected ?string $rolRequerido = null;

    /** Prefijos de rutas que responden JSON (fetch/AJAX). */
    private const PREFIJOS_JSON = ['api/', 'conversaciones', 'chat-ia/', 'intercambio/'];

    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $autenticado = (bool) $session->get('isLoggedIn')
            && (int) $session->get('id_usuario') > 0;

        $rolValido = $this->rolRequerido === null
            || strtolower((string) $session->get('rol')) === $this->rolRequerido;

        if ($autenticado && $rolValido) {
            return null;
        }

        if ($this->esPeticionJson($request)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'ok'      => false,
                    'mensaje' => 'Debes iniciar sesión.',
                ]);
        }

        return redirect()->to(base_url('?login_error=acceso'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->setHeader('Pragma', 'no-cache');
        $response->setHeader('Expires', '0');

        return $response;
    }

    private function esPeticionJson(RequestInterface $request): bool
    {
        if ($request->isAJAX()) {
            return true;
        }

        $ruta = ltrim($request->getUri()->getPath(), '/');

        foreach (self::PREFIJOS_JSON as $prefijo) {
            if (str_contains($ruta, $prefijo)) {
                return true;
            }
        }

        return str_contains($request->getHeaderLine('Accept'), 'application/json');
    }
}
