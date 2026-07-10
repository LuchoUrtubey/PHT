<?php
/**
 * PHT
 *
 * @author Telesphore
 * @link https://github.com/jetwitaussi/PHT
 * @version 3.0
 * @license "THE BEER-WARE LICENSE" (Revision 42):
 *          Telesphore wrote this file.  As long as you retain this notice you
 *          can do whatever you want with this stuff. If we meet some day, and you think
 *          this stuff is worth it, you can buy me a beer in return.
 */

namespace PHT\Network;

use PHT\Config;
use PHT\Log;
use PHT\Xml;

class Auth
{
    /**
     * @param string $callback
     * @param string $scope
     * @return boolean|\PHT\Config\AuthData
     */
    public static function getAuthorizeUrl($callback = null, $scope = null)
    {
        return self::getAuthUrl(Url::AUTH_URL, $callback, $scope);
    }

    /**
     * @param string $callback
     * @param string $scope
     * @return boolean|\PHT\Config\AuthData
     */
    public static function getAuthenticateUrl($callback = null, $scope = null)
    {
        return self::getAuthUrl(Url::AUTHC_URL, $callback, $scope);
    }

    /**
     * @param string $authPage
     * @param string $callback
     * @param string $scope
     */
    protected static function getAuthUrl($authPage, $callback, $scope): false|\PHT\Config\AuthData
    {
        $log = Log\Logger::getInstance();
        $params = [
            'oauth_consumer_key' => Config\Config::$consumerKey,
            'oauth_signature_method' => Request::SIGN_METHOD,
            'oauth_timestamp' => Request::getTimestamp(),
            'oauth_nonce' => Request::getNonce(),
            'oauth_callback' => $callback,
            'oauth_version' => Request::VERSION
        ];
        $signature = Request::buildSignature(Url::OAUTH_SERVER . Url::REQUEST_URL, $params);
        $params['oauth_signature'] = $signature;
        uksort($params, strcmp(...));
        $log->debug("[NETWORK] Query params:", $params);
        $url = Request::buildOauthUrl(Url::OAUTH_SERVER . Url::REQUEST_URL, $params);
        
        $return = Request::fetchUrl($url, false);
        parse_str($return, $parsed);

        if (!empty($parsed['oauth_token']) && !empty($parsed['oauth_token_secret'])) {
            $authData = new \PHT\Config\AuthData();
            $authData->temporaryToken = $parsed['oauth_token'];
            $authData->temporaryTokenSecret = $parsed['oauth_token_secret'];
            
            $urlParams = ['oauth_token' => $parsed['oauth_token']];
            if ($scope !== null) {
                $urlParams['scope'] = $scope;
            }
            $authData->url = Request::buildOauthUrl(Url::OAUTH_SERVER . $authPage, $urlParams);
            
            return $authData;
        }

        $log->error('[OAUTH] No request token received. Raw: ' . $return);
        return false;
    
    }

    /**
     * @param string $oauthFirstTokenSecret
     * @param string $token
     * @param string $verifier
     */
    public static function retrieveAccessToken($oauthFirstTokenSecret, $token, $verifier): false|\PHT\Config\AuthData
    {
        $log = Log\Logger::getInstance();
        $params = [
            'oauth_consumer_key' => Config\Config::$consumerKey,
            'oauth_signature_method' => Request::SIGN_METHOD,
            'oauth_timestamp' => Request::getTimestamp(),
            'oauth_nonce' => Request::getNonce(),
            'oauth_version' => Request::VERSION,
            'oauth_token' => $token,
            'oauth_verifier' => str_replace('#_=_', '', $verifier),
        ];
        $signature = Request::buildSignature(Url::OAUTH_SERVER . Url::ACCESS_URL, $params, $oauthFirstTokenSecret);
        $params['oauth_signature'] = $signature;
        uksort($params, strcmp(...));
        $log->debug("[NETWORK] Query params:", $params);
        $url = Request::buildOauthUrl(Url::OAUTH_SERVER . Url::ACCESS_URL, $params);
        
        $return = Request::fetchUrl($url, false);
        parse_str($return, $parsed);

        if (!empty($parsed['oauth_token']) && !empty($parsed['oauth_token_secret'])) {
            $authData = new \PHT\Config\AuthData();
            $authData->oauthToken = $parsed['oauth_token'];
            $authData->oauthTokenSecret = $parsed['oauth_token_secret'];
            
            return $authData;
        }

        $log->error('[OAUTH] No access token received. Raw: ' . $return);
        return false;

    }

    /**
     * Returns xml token object
     *
     * @param string $oauthToken
     * @param string $oauthTokenSecret
     */
    public static function checkToken($oauthToken = null, $oauthTokenSecret = null): \PHT\Xml\Token
    {
        if ($oauthToken === null) {
            $oauthToken = Config\Config::$oauthToken;
        }
        if ($oauthTokenSecret === null) {
            $oauthTokenSecret = Config\Config::$oauthTokenSecret;
        }
        $params = [
            'oauth_consumer_key' => Config\Config::$consumerKey,
            'oauth_signature_method' => Request::SIGN_METHOD,
            'oauth_timestamp' => Request::getTimestamp(),
            'oauth_nonce' => Request::getNonce(),
            'oauth_version' => Request::VERSION,
            'oauth_token' => $oauthToken,
        ];
        $signature = Request::buildSignature(Url::OAUTH_SERVER . Url::CHECK_URL, $params, $oauthTokenSecret);
        $params['oauth_signature'] = $signature;
        uksort($params, strcmp(...));
        Log\Logger::getInstance()->debug("[NETWORK] Query params:", $params);
        $url = Request::buildOauthUrl(Url::OAUTH_SERVER . Url::CHECK_URL, $params);
        return new Xml\Token(Request::fetchUrl($url, false));
    }

    /**
     * Invalidate a token
     *
     * @param string $oauthToken
     * @param string $oauthTokenSecret
     */
    public static function invalidateToken($oauthToken = null, $oauthTokenSecret = null): void
    {
        if ($oauthToken === null) {
            $oauthToken = Config\Config::$oauthToken;
        }
        if ($oauthTokenSecret === null) {
            $oauthTokenSecret = Config\Config::$oauthTokenSecret;
        }
        $params = [
            'oauth_consumer_key' => Config\Config::$consumerKey,
            'oauth_signature_method' => Request::SIGN_METHOD,
            'oauth_timestamp' => Request::getTimestamp(),
            'oauth_nonce' => Request::getNonce(),
            'oauth_version' => Request::VERSION,
            'oauth_token' => $oauthToken,
        ];
        $signature = Request::buildSignature(Url::OAUTH_SERVER . Url::INVAL_URL, $params, $oauthTokenSecret);
        $params['oauth_signature'] = $signature;
        uksort($params, strcmp(...));
        Log\Logger::getInstance()->debug("[NETWORK] Query params:", $params);
        $url = Request::buildOauthUrl(Url::OAUTH_SERVER . Url::INVAL_URL, $params);
        Request::fetchUrl($url, false);
    }
}
