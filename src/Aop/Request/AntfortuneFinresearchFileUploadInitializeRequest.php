<?php

namespace AlipaySdk\Aop\Request;

/**
 * ALIPAY API: antfortune.finresearch.file.upload.initialize request
 *
 * @author auto create
 * @since 1.0, 2024-05-20 10:42:03
 */
class AntfortuneFinresearchFileUploadInitializeRequest
{
    /**
     * 合作方内部的用户体系用户信息
     **/
    private $buUniqueId;

    /**
     * 上传文件的二进制流，最大支持30M
     **/
    private $fileContent;

    /**
     * 上传的文件名称
     **/
    private $fileName;

    /**
     * 文件的格式
     **/
    private $fileType;

    /**
     * 小助分配给用户的租户id
     **/
    private $tenantId;

    private $apiParas    = [];
    private $terminalType;
    private $terminalInfo;
    private $prodCode;
    private $apiVersion  = "1.0";
    private $notifyUrl;
    private $returnUrl;
    private $needEncrypt = false;

    public function getBuUniqueId()
    {
        return $this->buUniqueId;
    }

    public function setBuUniqueId($buUniqueId)
    {
        $this->buUniqueId               = $buUniqueId;
        $this->apiParas["bu_unique_id"] = $buUniqueId;
    }

    public function getFileContent()
    {
        return $this->fileContent;
    }

    public function setFileContent($fileContent)
    {
        $this->fileContent              = $fileContent;
        $this->apiParas["file_content"] = $fileContent;
    }

    public function getFileName()
    {
        return $this->fileName;
    }

    public function setFileName($fileName)
    {
        $this->fileName              = $fileName;
        $this->apiParas["file_name"] = $fileName;
    }

    public function getFileType()
    {
        return $this->fileType;
    }

    public function setFileType($fileType)
    {
        $this->fileType              = $fileType;
        $this->apiParas["file_type"] = $fileType;
    }

    public function getTenantId()
    {
        return $this->tenantId;
    }

    public function setTenantId($tenantId)
    {
        $this->tenantId              = $tenantId;
        $this->apiParas["tenant_id"] = $tenantId;
    }

    public function getApiMethodName()
    {
        return "antfortune.finresearch.file.upload.initialize";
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
