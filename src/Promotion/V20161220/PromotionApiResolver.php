<?php

namespace AlibabaCloud\Promotion\V20161220;

use AlibabaCloud\Client\Resolver\ApiResolver;

/**
 * @method CheckCode checkCode(array $options = [])
 * @method ClaimCode claimCode(array $options = [])
 * @method FindCode findCode(array $options = [])
 * @method FindLatestUserCode findLatestUserCode(array $options = [])
 * @method GetClickDetail getClickDetail(array $options = [])
 * @method GetPromotionClickDetail getPromotionClickDetail(array $options = [])
 * @method SaveCodeCommonUseLog saveCodeCommonUseLog(array $options = [])
 */
class PromotionApiResolver extends ApiResolver
{
}

class Rpc extends \AlibabaCloud\Client\Resolver\Rpc
{
    /** @var string */
    public $product = 'Promotion';

    /** @var string */
    public $version = '2016-12-20';

    /** @var string */
    public $method = 'POST';

    /** @var string */
    public $serviceCode = 'hsf??????';
}

/**
 * @method string getCode()
 * @method string getAliuid()
 */
class CheckCode extends Rpc
{

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withCode($value)
    {
        $this->data['Code'] = $value;
        $this->options['query']['code'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withAliuid($value)
    {
        $this->data['Aliuid'] = $value;
        $this->options['query']['aliuid'] = $value;

        return $this;
    }
}

/**
 * @method string getDefinitionCode()
 * @method string getAliuid()
 */
class ClaimCode extends Rpc
{

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withDefinitionCode($value)
    {
        $this->data['DefinitionCode'] = $value;
        $this->options['query']['definitionCode'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withAliuid($value)
    {
        $this->data['Aliuid'] = $value;
        $this->options['query']['aliuid'] = $value;

        return $this;
    }
}

/**
 * @method string getCode()
 */
class FindCode extends Rpc
{

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withCode($value)
    {
        $this->data['Code'] = $value;
        $this->options['query']['code'] = $value;

        return $this;
    }
}

/**
 * @method string getDefinitionCode()
 * @method string getAliuid()
 */
class FindLatestUserCode extends Rpc
{

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withDefinitionCode($value)
    {
        $this->data['DefinitionCode'] = $value;
        $this->options['query']['definitionCode'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withAliuid($value)
    {
        $this->data['Aliuid'] = $value;
        $this->options['query']['aliuid'] = $value;

        return $this;
    }
}

/**
 * @method string getChannel()
 * @method string getNeedToDecrypt()
 */
class GetClickDetail extends Rpc
{

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withChannel($value)
    {
        $this->data['Channel'] = $value;
        $this->options['query']['channel'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withNeedToDecrypt($value)
    {
        $this->data['NeedToDecrypt'] = $value;
        $this->options['query']['needToDecrypt'] = $value;

        return $this;
    }
}

/**
 * @method string getChannel()
 * @method string getNeedToDecrypt()
 */
class GetPromotionClickDetail extends Rpc
{

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withChannel($value)
    {
        $this->data['Channel'] = $value;
        $this->options['query']['channel'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withNeedToDecrypt($value)
    {
        $this->data['NeedToDecrypt'] = $value;
        $this->options['query']['needToDecrypt'] = $value;

        return $this;
    }
}

/**
 * @method string getCodeId()
 * @method string getUsedScene()
 * @method string getMemo()
 * @method string getUsedAliyunId()
 * @method string getUsedTime()
 */
class SaveCodeCommonUseLog extends Rpc
{

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withCodeId($value)
    {
        $this->data['CodeId'] = $value;
        $this->options['query']['codeId'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withUsedScene($value)
    {
        $this->data['UsedScene'] = $value;
        $this->options['query']['usedScene'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withMemo($value)
    {
        $this->data['Memo'] = $value;
        $this->options['query']['memo'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withUsedAliyunId($value)
    {
        $this->data['UsedAliyunId'] = $value;
        $this->options['query']['usedAliyunId'] = $value;

        return $this;
    }

    /**
     * @param string $value
     *
     * @return $this
     */
    public function withUsedTime($value)
    {
        $this->data['UsedTime'] = $value;
        $this->options['query']['usedTime'] = $value;

        return $this;
    }
}
