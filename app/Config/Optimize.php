<?php

namespace Config;

/**
 * Optimization Configuration.
 *
 * NOTE: This class does not extend BaseConfig for performance reasons.
 *       So you cannot replace the property values with Environment Variables.
 *
 * WARNING: Do not use these options when running the app in the Worker Mode.
 */
class Optimize
{
    /**
     * --------------------------------------------------------------------------
     * Config Caching
     * --------------------------------------------------------------------------
     *
     * Dimatikan: cache config disimpan satu file bersama (writable/cache),
     * sehingga 18 server pratinjau tema (tools/themes/serve.sh) saling
     * menimpa dan baseURL membeku di nilai proses pertama. Nilai per proses
     * (mis. env CMS_THEME / app.baseURL) hanya terbaca bila config dibangun
     * tiap request. Nyalakan ulang lewat env `app.configCacheEnabled=true`
     * untuk server produksi tunggal.
     *
     * @see https://codeigniter.com/user_guide/concepts/factories.html#config-caching
     */
    public bool $configCacheEnabled = false;

    /**
     * --------------------------------------------------------------------------
     * Config Caching
     * --------------------------------------------------------------------------
     *
     * @see https://codeigniter.com/user_guide/concepts/autoloader.html#file-locator-caching
     */
    public bool $locatorCacheEnabled = true;
}
