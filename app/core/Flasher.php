<?php

class Flasher
{
  public static function setFlash($context, $message, $action, $type)
  {
    $_SESSION['flash'] = [
      'context' => $context,
      'message' => $message,
      'action'  => $action,
      'type'  => $type
    ];
  }

  public static function flash()
  {
    if (isset($_SESSION['flash'])) {
      //flasher authentication
      if ($_SESSION['flash']['context'] == 'Login' || $_SESSION['flash']['context'] == 'Registrasi') {
        if ($_SESSION['flash']['type'] == 'success') {
          echo '<div id="flash-message"  class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">' . $_SESSION['flash']['context'] . ' <span class="font-medium">' . $_SESSION['flash']['message'] . ' ' . $_SESSION['flash']['action'] . '!</span>
                </div>';
        } else {
          echo '<div id="flash-message"  class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 " role="alert">' . $_SESSION['flash']['context'] . ' <span class="font-medium">' . $_SESSION['flash']['message'] . ' ' . $_SESSION['flash']['action'] . '!</span>
                </div>';
        }
      } else {
        // flasher non authentication
        if ($_SESSION['flash']['type'] == 'success') {
          echo '<div id="flash-message"  class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert"> 
              Data ' . $_SESSION['flash']['context'] . ' <span class="font-medium">' . $_SESSION['flash']['message'] . ' ' . $_SESSION['flash']['action'] . '!</span>
              </div>';
        } else if ($_SESSION['flash']['type'] == 'danger') {
          echo '<div id="flash-message"  class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 " role="alert"> 
              Data ' . $_SESSION['flash']['context'] . ' <span class="font-medium">' . $_SESSION['flash']['message'] . ' ' . $_SESSION['flash']['action'] . '!</span>
              </div>';
        }
      }

      echo '<script>
              setTimeout(function() {
                  const flashMessage = document.getElementById("flash-message");
                  if (flashMessage) {
                      flashMessage.style.transition = "opacity 0.5s ease";
                      flashMessage.style.opacity = "0";
                      setTimeout(function() {
                          flashMessage.remove();
                      }, 500);
                  }
              }, 2000);
            </script>';

      unset($_SESSION['flash']);
    }
  }
}
