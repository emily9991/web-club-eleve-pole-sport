<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bienvenido a Club Deportivo Elevé Pole Club</title>
</head>
<body style="margin:0;padding:0;background-color:#e3f4f2;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0d2628;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#e3f4f2;padding:28px 14px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:580px;background-color:#f6fcfa;border:1px solid #8fd3cf;border-radius:18px;overflow:hidden;">
          <!-- Encabezado -->
          <tr>
            <td style="background:linear-gradient(135deg,#124e52 0%,#1d6d70 100%);padding:28px 28px 22px;border-bottom:3px solid #ff9900;">
              <p style="margin:0 0 6px;font-size:12px;letter-spacing:1.4px;text-transform:uppercase;color:#9df0ec;font-weight:700;">
                Bogotá D.C. · Comunidad Deportiva
              </p>
              <h1 style="margin:0;font-size:24px;line-height:1.25;color:#ffffff;font-weight:800;">
                ¡Te damos la bienvenida a Club Deportivo Elevé Pole Club!
              </h1>
            </td>
          </tr>

          <!-- Cuerpo -->
          <tr>
            <td style="padding:28px;">
              @php
                $nombreFormateado = mb_convert_case(mb_strtolower((string) $user->name, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
              @endphp
              <p style="margin:0 0 14px;font-size:16px;line-height:1.6;color:#0d2628;">
                Hola, <strong style="color:#0f5c60;">{{ $nombreFormateado }}</strong>,
              </p>
              <p style="margin:0 0 14px;font-size:15px;line-height:1.65;color:#23474a;">
                Qué alegría tenerte aquí. Tu cuenta ya está activa y desde hoy tienes un espacio para acompañarte en tus entrenamientos, novedades y procesos dentro del club.
              </p>

              <!-- Tarjeta de estado -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:18px 0 22px;background-color:#dff3f0;border:1px solid #9ad7d3;border-radius:14px;">
                <tr>
                  <td style="padding:16px 18px;">
                    <p style="margin:0 0 4px;font-size:12px;text-transform:uppercase;letter-spacing:0.8px;color:#0f5c60;font-weight:700;">
                      Estado de tu cuenta
                    </p>
                    <p style="margin:0;font-size:15px;line-height:1.5;color:#0d2628;font-weight:600;">
                      @if ($user->es_afiliado)
                        Afiliado al Club Elevé
                      @else
                        Cuenta creada · Sin afiliación registrada aún
                      @endif
                      @if ($user->codigo_afiliacion)
                        <span style="display:block;margin-top:4px;font-size:13px;font-weight:500;color:#23474a;">
                          Código de afiliación: <strong style="color:#b86500;">{{ $user->codigo_afiliacion }}</strong>
                        </span>
                      @endif
                    </p>
                  </td>
                </tr>
              </table>

              <!-- Botón principal -->
              <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 22px;">
                <tr>
                  <td align="center" style="border-radius:999px;background-color:#ff9900;">
                    <a href="{{ route('panel.usuario') }}" style="display:inline-block;padding:12px 24px;font-size:15px;font-weight:800;color:#092022;text-decoration:none;border-radius:999px;">
                      Ir a Mi cuenta
                    </a>
                  </td>
                </tr>
              </table>

              <p style="margin:0 0 10px;font-size:14px;line-height:1.6;color:#23474a;">
                Desde tu panel podrás consultar tu estado, revisar próximas actividades y dar tus primeros pasos:
              </p>
              <ul style="margin:0 0 20px;padding-left:18px;font-size:14px;line-height:1.7;color:#1b3d40;">
                <li><a href="{{ url('/como-afiliarte') }}" style="color:#0f6b70;font-weight:600;text-decoration:none;">Conocer cómo afiliarte</a> si aún no vinculaste tu código.</li>
                <li><a href="{{ url('/eventos') }}" style="color:#0f6b70;font-weight:600;text-decoration:none;">Explorar eventos y convocatorias</a> del club.</li>
                <li>Si representas a un menor de edad, recuerda gestionar la autorización bajo la Ley 1581 de 2012 antes de enviar documentación.</li>
              </ul>

              <p style="margin:0;font-size:14px;line-height:1.6;color:#23474a;">
                ¿Tienes alguna duda o necesitas apoyo? Escríbenos a
                <a href="mailto:elevepoleclub@gmail.com" style="color:#c26b00;text-decoration:none;font-weight:700;">elevepoleclub@gmail.com</a>; siempre será un gusto acompañarte.
              </p>
            </td>
          </tr>

          <!-- Pie -->
          <tr>
            <td style="padding:18px 28px;background-color:#d2ece8;border-top:1px solid #a8dcd8;font-size:12px;line-height:1.6;color:#355c5f;">
              <p style="margin:0 0 6px;">
                <a href="{{ url('/terminos-y-condiciones') }}" style="color:#1b4f52;text-decoration:underline;">Términos y condiciones</a>
                &nbsp;·&nbsp;
                <a href="{{ url('/privacidad') }}" style="color:#1b4f52;text-decoration:underline;">Política de tratamiento de datos</a>
              </p>
              <p style="margin:0;">© {{ date('Y') }} Club Deportivo Elevé Pole Club. Todos los derechos reservados.</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
