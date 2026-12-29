<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 - 找不到頁面</title>
  <link rel="stylesheet" href="../css/notfound.css">
</head>
<body>
  <div class="bg-pattern" aria-hidden="true"></div>

  <main class="container">
    <section class="card">
      <div class="status-badge">錯誤代碼 404</div>

      <h1 class="error-code" aria-hidden="true">404</h1>

      <h2 class="title">找不到您要造訪的頁面</h2>
      <p class="description">
        抱歉，您尋找的頁面可能已被移除、重新命名，或是您輸入的網址有誤。請確認網址是否正確，或點擊下方按鈕回到首頁。
      </p>

      <div class="actions">
        <!-- 若部署於網站根目錄，href="/" 會自動回到首頁；若為本機直接開啟檔案測試，可改為 href="index.html" -->
        <a href="/" class="btn-home">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
          <span>返回首頁</span>
        </a>
      </div>
    </section>
  </main>
</body>
</html>