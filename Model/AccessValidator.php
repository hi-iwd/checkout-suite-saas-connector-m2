<?php

namespace IWD\CheckoutConnector\Model;

use IWD\CheckoutConnector\Helper\Data as Helper;

/**
 * Class AddressStep
 *
 * @package IWD\CheckoutConnector\Model
 */
class AccessValidator
{
    /**
     * @var Helper
     */
    private $helper;

    /**
     * AccessValidator constructor.
     *
     * @param Helper $helper
     */
    public function __construct(
        Helper $helper
    ) {
        $this->helper = $helper;
    }

    /**
     * @param $tokens
     * @return bool
     */
    public function checkAccess($tokens)
    {
        $integrationApiSecret = (string) $this->helper->getIntegrationApiSecret();

        // Without a saved secret, any request sending an empty secret would match
        if ($integrationApiSecret === '') {
            return false;
        }

        if (!is_array($tokens) || !isset($tokens['secret']) || !is_string($tokens['secret'])) {
            return false;
        }

        // Constant-time comparison, so response timing does not reveal the secret
        return hash_equals($integrationApiSecret, $tokens['secret']);
    }
}

