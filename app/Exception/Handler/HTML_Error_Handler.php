<?php

namespace App\Exception\Handler;

use 
    Slim\App,

    Slim\Exception\HttpBadRequestException,
    Slim\Exception\HttpForbiddenException,
    Slim\Exception\HttpInternalServerErrorException,
    Slim\Exception\HttpMethodNotAllowedException,
    Slim\Exception\HttpNotFoundException,
    Slim\Exception\HttpNotImplementedException,
    Slim\Exception\HttpUnauthorizedException,

    Psr\Log\LoggerInterface,

    Psr\Http\Message\ServerRequestInterface as Request,
    Psr\Http\Message\ResponseInterface as Response, 

    Throwable;
    
class HTML_Error_Handler {

    protected $aApp;
    protected $cContainer;

    public function __construct (App $aApp) { 

        $this -> aApp = $aApp;
        $this -> cContainer = $aApp -> getContainer();
    
    }

    private function getExceptionDetail (Throwable $te) {

        // Any exception that is not an HTTP error is an internal server error.
        $iCode = 500;
        $strMessage = 'Error: An error has occurred.';
        $strDescription = 'Description: An error has occurred.';
        $iLine = 0;
        $strFile = '';
        $mixPrevious = null;
        $mixTrace = null;

        // HttpBadRequestException
        // HttpForbiddenException
        // HttpInternalServerErrorException
        // HttpMethodNotAllowedException
        // HttpNotFoundException
        // HttpNotImplementedException
        // HttpUnauthorizedException

        switch (true) {
            case $te instanceof HttpBadRequestException:
            case $te instanceof HttpForbiddenException:
            case $te instanceof HttpInternalServerErrorException:
            case $te instanceof HttpMethodNotAllowedException:
            case $te instanceof HttpNotFoundException:
            case $te instanceof HttpNotImplementedException:
            case $te instanceof HttpUnauthorizedException:
                $iCode = $te -> getCode();
                $strMessage = 'Error: ' . $te -> getMessage();
                $strDescription = $te -> getDescription();
                $iLine = $te -> getLine();
                $strFile = $te -> getFile();
                $mixPrevious = $te -> getPrevious();
                $mixTrace = $te -> getTrace();

                break;
        }

        return [
            'CODE' => $iCode,
            'MESSAGE' => $strMessage,
            'DESCRIPTION' => $strDescription,
            'LINE' => $iLine,
            'FILE' => $strFile,
            'PREVIOUS' => $mixPrevious,
            'TRACE' => $mixTrace
        ];

    }

    public function getHandler (Request $rRequest, Throwable $te, bool $bDisplayErrorDetails, bool $bLogErrors, bool $bLogErrorDetails, ?LoggerInterface $liLogger = null) {

        $aConfig = $this -> cContainer -> get('config');

        $aException = $this -> getExceptionDetail($te);

        if ($liLogger) $liLogger -> error($aException['MESSAGE']);

        if (!$bDisplayErrorDetails) unset($aException['DESCRIPTION'], $aException['LINE'], $aException['FILE'], $aException['PREVIOUS'], $aException['TRACE']);

        // d($aException);

        // The response keeps the real status code (404, 405, 500...).
        $rResponse = $this -> aApp -> getResponseFactory() -> createResponse((int) $aException['CODE']);

        $strExtension = $aConfig['view']['provider'] == 'php-view' ? 'php' : 'twig';

        $aData = [
            'strTitle' => 'Welcome - Slim + (Twig | PHP - View)',
            'strDescription' => 'Welcome to the oficial page Slim + (Twig | PHP - View).',
            'aEnvironment' => $_ENV,
            'aException' => $aException
        ];

        $strTemplate = $this -> mtdGetTemplate($aConfig, $strExtension, (int) $aException['CODE']);

        // No error page for this code: plain message with the right status code.
        if (is_null($strTemplate)) {
            $rResponse -> getBody() -> write($aException['MESSAGE']);

            return $rResponse;
        }

        // Module error pages (module/<name>/error/...) also need the ViteJS and View helpers, as in Error_Controller.
        if (str_starts_with($strTemplate, 'module/')) {
            $aEnvironment = $_ENV;

            if (class_exists('App\\Tool\\Tool_ViteJS'))
                $aData['cViteJS'] = new \App\Tool\Tool_ViteJS(
                    $aEnvironment['VITE_SERVER_ORIGIN_URL'] ?? '',
                    $aEnvironment['VITE_SERVER_ORIGIN_PORT'] ?? '',
                    $aEnvironment['VITE_ENTRY'] ?? '',
                    $aEnvironment['VITE_OUTDIR'] ?? '',
                    null,
                    null,
                    $aEnvironment['APP_ENV'] ?? '',
                    ($aEnvironment['APP_ENV'] ?? '') == 'devel'
                );

            if (class_exists('App\\Tool\\Tool_View')) $aData['cView'] = \App\Tool\Tool_View::class;
        }

        return $this -> cContainer -> get('view') -> render($rResponse, $strTemplate, [ 'aPage' => $aData ]);

    }

    /**
     * Error page for a status code: "error/<code>" or, for the module based projects, "module/<name>/error/<code>".
     * Codes without a page fall back to the 500 page; null when there is none.
     */
    private function mtdGetTemplate (array $aConfig, string $strExtension, int $iCode) {

        $strProvider = $aConfig['view']['provider'];
        $strPath = rtrim($aConfig['view'][ $strProvider ]['path'] ?? '', '/');

        foreach ([ $iCode, 500 ] as $iTry) {
            $strFile = 'error/' . $iTry . '.' . $strExtension;

            if (is_file($strPath . '/' . $strFile)) return $strFile;

            foreach (glob($strPath . '/module/*/error/' . $iTry . '.' . $strExtension) ?: [] as $strModuleFile)
                return substr($strModuleFile, strlen($strPath) + 1);
        }

        return null;

    }

}