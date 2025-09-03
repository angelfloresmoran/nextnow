<?php
// backend/news.php - Fetch simple de RSS de tecnología y salida JSON
header("Content-Type: application/json; charset=utf-8");

$rsses = [
  "https://www.theverge.com/rss/index.xml",
  "https://hnrss.org/frontpage",
  "https://www.wired.com/feed/rss"
];

function fetch_rss($url) {
  $ctx = stream_context_create([
    'http' => ['timeout' => 5, 'ignore_errors' => true],
    'https' => ['timeout' => 5, 'ignore_errors' => true]
  ]);
  $xml = @file_get_contents($url, false, $ctx);
  if (!$xml) return [];
  libxml_use_internal_errors(true);
  $feed = @simplexml_load_string($xml);
  if (!$feed) return [];
  $items = [];
  if (isset($feed->channel->item)) {
    foreach ($feed->channel->item as $it) {
      $items[] = [
        "title" => (string)$it->title,
        "link" => (string)$it->link,
        "pubDate" => (string)$it->pubDate
      ];
    }
  } elseif (isset($feed->entry)) { // Atom
    foreach ($feed->entry as $entry) {
      $link = "";
      foreach ($entry->link as $lnk) {
        $attrs = $lnk->attributes();
        if ($attrs && (string)$attrs['rel'] !== 'self') { $link = (string)$attrs['href']; break; }
      }
      $items[] = [
        "title" => (string)$entry->title,
        "link" => $link,
        "pubDate" => (string)$entry->updated
      ];
    }
  }
  return $items;
}

$all = [];
foreach ($rsses as $u) {
  $all = array_merge($all, fetch_rss($u));
}

usort($all, function($a, $b) {
  return strtotime($b["pubDate"] ?? "now") <=> strtotime($a["pubDate"] ?? "now");
});

echo json_encode(array_slice($all, 0, 15));
?>
