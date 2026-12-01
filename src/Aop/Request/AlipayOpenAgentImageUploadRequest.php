<?php

namespace AlipaySdk\Aop\Request;

/**
 * ALIPAY API: alipay.open.agent.image.upload request
 *
 * @author auto create
 * @since 1.0, 2025-06-17 11:22:28
 */
class AlipayOpenAgentImageUploadRequest
{
    /**
     * 智能体图片，具体如下：
     * ● 图片格式仅支持：jpg、jpeg、png
     **/
    private $imageContent;

    /**
     * 智能体图片类型，包括智能体头像，智能体背景图
     **/
    private $imageType;

    private $apiParas    = [];
    private $terminalType;
    private $terminalInfo;
    private $prodCode;
    private $apiVersion  = "1.0";
    private $notifyUrl;
    private $returnUrl;
    private $needEncrypt = false;

    public function getImageContent()
    {
        return $this->imageContent;
    }

    public function setImageContent($imageContent)
    {
        $this->imageContent              = $imageContent;
        $this->apiParas["image_content"] = $imageContent;
    }

    public function getImageType()
    {
        return $this->imageType;
    }

    public function setImageType($imageType)
    {
        $this->imageType              = $imageType;
        $this->apiParas["image_type"] = $imageType;
    }

    public function getApiMethodName()
    {
        return "alipay.open.agent.image.upload";
    }

    public function getNotifyUrl()
    {
        return $this->notifyUrl;
    }

    public function setNotifyUrl($notifyUrl)
    {
        $this->notifyUrl = $notifyUrl;
    }

    public function getReturnUrl()
    {
        return $this->returnUrl;
    }

    public function setReturnUrl($returnUrl)
    {
        $this->returnUrl = $returnUrl;
    }

    public function getApiParas()
    {
        return $this->apiParas;
    }

    public function getTerminalType()
    {
        return $this->terminalType;
    }

    public function setTerminalType($terminalType)
    {
        $this->terminalType = $terminalType;
    }

    public function getTerminalInfo()
    {
        return $this->terminalInfo;
    }

    public function setTerminalInfo($terminalInfo)
    {
        $this->terminalInfo = $terminalInfo;
    }

    public function getProdCode()
    {
        return $this->prodCode;
    }

    public function setProdCode($prodCode)
    {
        $this->prodCode = $prodCode;
    }

    public function getApiVersion()
    {
        return $this->apiVersion;
    }

    public function setApiVersion($apiVersion)
    {
        $this->apiVersion = $apiVersion;
    }

    public function getNeedEncrypt()
    {
        return $this->needEncrypt;
    }

    public function setNeedEncrypt($needEncrypt)
    {
        $this->needEncrypt = $needEncrypt;
    }

}
