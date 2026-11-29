<?php
declare(strict_types=1);

$base = $argv[1] ?? '/app/www/src';
require_once "$base/3rdparty/autoload.php";

use phpseclib3\Crypt\RSA;

$sigPath = "$base/core/signature.json";
$rootPath = "$base/resources/codesigning/root.crt";

$caKey = openssl_pkey_new(['private_key_bits' => 4096, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
$caCsr = openssl_csr_new(['commonName' => 'Nextcloud Container Build Root CA'], $caKey, ['digest_alg' => 'sha512']);
$caCert = openssl_csr_sign($caCsr, null, $caKey, 3650, ['digest_alg' => 'sha512', 'x509_extensions' => 'v3_ca']);
openssl_x509_export($caCert, $caPem);

$coreKey = openssl_pkey_new(['private_key_bits' => 4096, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
$coreCsr = openssl_csr_new(['commonName' => 'core'], $coreKey, ['digest_alg' => 'sha512']);
$coreCert = openssl_csr_sign($coreCsr, $caCert, $caKey, 3650, ['digest_alg' => 'sha512']);
openssl_x509_export($coreCert, $corePem);
openssl_pkey_export($coreKey, $coreKeyPem);

$rootContent = file_get_contents($rootPath);
preg_match_all('/-----BEGIN CERTIFICATE-----.*?-----END CERTIFICATE-----/s', (string)$rootContent, $m);
$origCerts = [$m[0][0]];
file_put_contents($rootPath, implode("\n", $origCerts) . "\n" . trim($caPem) . "\n");

$sigData = json_decode((string)file_get_contents($sigPath), true);
$hashes = $sigData['hashes'];

foreach (array_keys($hashes) as $rel) {
    if (str_starts_with($rel, '3rdparty/')) {
        unset($hashes[$rel]);
    }
}

$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator("$base/3rdparty", RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);
$baseLen = strlen($base) + 1;
foreach ($it as $file => $info) {
    if ($info->isDir()) {
        continue;
    }
    $rel = substr((string)$file, $baseLen);
    $hashes[$rel] = hash_file('sha512', (string)$file);
}
$hashes['resources/codesigning/root.crt'] = hash_file('sha512', $rootPath);
ksort($hashes);

/** @var RSA\PrivateKey $priv */
$priv = RSA::loadPrivateKey($coreKeyPem)
    ->withPadding(RSA::SIGNATURE_PSS)
    ->withHash('sha1')
    ->withMGFHash('sha512')
    ->withSaltLength(0);

$signature = $priv->sign((string)json_encode($hashes));
$sigData['hashes'] = $hashes;
$sigData['signature'] = base64_encode($signature);
$sigData['certificate'] = $corePem;

file_put_contents($sigPath, json_encode($sigData, JSON_PRETTY_PRINT));
echo "Re-signed $sigPath (" . count($hashes) . " files)\n";
