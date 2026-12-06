<?php

declare(strict_types=1);

namespace hulang\filesystem\driver;

use hulang\filesystem\Driver;
use hulang\web\WebAdapter;

class Web extends Driver
{
    /**
     * 配置参数（密钥与接口地址请在应用配置 filesystem.disks.* 中覆盖，不要写入仓库）
     * @var array
     */
    protected $config = [
        // 上传/操作接口地址（POST {ops, path, content} / {ops, action, path}）
        'domain' => '',
        // 公开访问直链根地址（必填，read/fileExists/元数据等读取类操作依赖它）
        'url' => '',
        // 密钥ID
        'secret_id' => '',
        // 密钥KEY
        'secret_key' => '',
        // 储存桶名称
        'bucket' => 'file',
    ];

    /**
     * 创建适配器实例
     */
    protected function createAdapter()
    {
        return new WebAdapter($this->config);
    }

    /**
     * 获取文件访问地址
     * @param string $path 文件路径
     * @return mixed|string
     */
    public function getUrl(string $path)
    {
        if (!empty($this->config['url'])) {
            return $this->concatPathToUrl($this->config['url'], $path);
        }

        // 注意：这里不能回落到 parent::url()——Driver::url() 会按 method_exists 回调到
        // 本方法，形成无限递归。url 未配置时直接给出明确错误。
        throw new \RuntimeException('web 磁盘未配置访问直链 url，无法生成文件访问地址');
    }
}
