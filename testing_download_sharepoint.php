<?php
$siteUrl = "https://intiland.sharepoint.com";
$fileRelativeUrl = "/:b:/s/DokumenTanah/EdoIZmswnUVKnD0xZTWvDmkBWv1PrlZuz4hSXwiDQvRRzA?e=GptSpr";
$accessToken = "YOUR_ACCESS_TOKEN"; // Get this via OAuth2

$downloadUrl = $siteUrl . "/_api/web/GetFileByServerRelativeUrl('" . rawurlencode($fileRelativeUrl) . "')/\$value";

$ch = curl_init($downloadUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "Accept: application/octet-stream"
]);
$response = curl_exec($ch);

if (curl_getinfo($ch, CURLINFO_HTTP_CODE) == 200) {
    file_put_contents("downloaded_file.pdf", $response);
    echo "File downloaded successfully.";
} else {
    echo "Error downloading file: " . curl_error($ch);
}
curl_close($ch);
?>