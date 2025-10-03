<?php
    require_once(__DIR__ . "/../service/LoginService.php");
    require_once(__DIR__ . "/../dao/UsuarioDAO.php");

    class LoginController {
        private LoginService $loginService;
        private UsuarioDAO $usuarioDAO;

    public function __construct() {
        $this->loginService = new LoginService();
        $this->usuarioDAO = new UsuarioDAO();
    }

        public function login($login, $senha) {
            $erros = $this->loginService->ValidarLogin($login, $senha);

            if(!$erros) {
                $usuario = $this->usuarioDAO->findByLoginSenha($login, $senha);

                if($usuario) {
                    //Rotina para logar com a sessão do PHP.
                    $this->loginService->salvarUsuarioSessao($usuario);
                } else {
                    array_push($erros, "login ou senha inválidos!");
                }
            }

            return $erros;
        }
    }