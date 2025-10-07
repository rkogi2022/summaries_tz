<?php

class Application
{
    /** @var null The controller */
    private $url_controller = null;

    /** @var null The method (of the above controller), often also named "action" */
    private $url_action = null;

    /** @var array URL parameters */
    private $url_params = array();

    /**
     * "Start" the application:
     * Analyze the URL elements and call the according controller/method or fallback
     */
    public function __construct()
    {
        // Split the URL
        $this->splitUrl();

        // Default controller if none provided
        if (!$this->url_controller) {
            require APP . 'controller/home.php';
            $page = new home(); // lowercase class name
            $page->index();
            return;
        }

        // Use lowercase filenames and class names
        $controllerFile = APP . 'controller/' . strtolower($this->url_controller) . '.php';

        if (file_exists($controllerFile)) {
            require $controllerFile;
            $controllerName = strtolower($this->url_controller); // lowercase class
            $this->url_controller = new $controllerName();

            // Call the action if it exists and is not null
            if ($this->url_action !== null && method_exists($this->url_controller, $this->url_action)) {
                if (!empty($this->url_params)) {
                    call_user_func_array([$this->url_controller, $this->url_action], $this->url_params);
                } else {
                    $this->url_controller->{$this->url_action}();
                }
            } else {
                // Call default index() if action is null or empty
                if ($this->url_action === null || $this->url_action === '') {
                    $this->url_controller->index();
                } else {
                    header('Location: ' . URL . 'problem');
                    exit();
                }
            }

        } else {
            header('Location: ' . URL . 'problem');
            exit();
        }
    }

    /**
     * Get and split the URL
     */
    private function splitUrl()
    {
        if (isset($_GET['url'])) {
            $url = trim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);

            $this->url_controller = $url[0] ?? null;
            $this->url_action = $url[1] ?? null;

            unset($url[0], $url[1]);
            $this->url_params = array_values($url);
        }
    }
}
