<?php

namespace AlipaySdk\Aop\Request;

/**
 * ALIPAY API: alipay.fund.expandindirect.image.upload request
 *
 * @author auto create
 * @since 1.0, 2026-11-17 19:08:00
 */
class AlipayFundExpandindirectImageUploadRequest
{
    /**
     * 场景码
     **/
    private $bizScene;

    /**
     * 图片二进制字节流，最大为10M
     **/
    private $imageContent;

    /**
     * 图片格式，支持格式：jpg、jpeg、png、pdf
     **/
    private $imageType;

    /**
     * 产品码
     **/
    private $productCode;

    private $apiParas    = [];
    private $terminalType;
    private $terminalInfo;
    private $prodCode;
    private $apiVersion  = "1.0";
    private $notifyUrl;
    private $returnUrl;
    private $needEncrypt = false;

    public function getBizScene()
    {
        return $this->bizScene;
    }

    public function setBizScene($bizScene)
    {
        $this->bizScene              = $bizScene;
        $this->apiParas["biz_scene"] = $bizScene;
    }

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

    public function getProductCode()
    {
        return $this->productCode;
    }

    public function setProductCode($productCode)
    {
        $this->productCode              = $productCode;
        $this->apiParas["product_code"] = $productCode;
    }

    public function getApiMethodName()
    {
        return "alipay.fund.expandindirect.image.upload";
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
