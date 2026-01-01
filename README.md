# 🧋 Drink Shop – PHP Factory Pattern Demo

![系統畫面](./screenshot1.png)
![系統畫面](./screenshot2.png)
![系統畫面](./screenshot3.png)

一個使用 **PHP + Factory Pattern** 實作的簡易飲料店點餐系統，包含 **商品列表、購物車、結帳流程**，並展示 **正確的物件建立與商業邏輯分層設計**。

本專案目標不是功能複雜，而是 **「架構正確、責任清楚、可擴充」**。

---

## 📌 專案特色

- ✅ 使用 **Factory Pattern** 建立飲料物件，隔離物件創建邏輯。
- ✅ 使用 **Service Layer** 處理結帳商業邏輯，避免 Controller 過於肥大。
- ✅ 前台頁面不直接依賴具體飲料類別，符合 **依賴反轉原則 (DIP)**。
- ✅ 價格與商品邏輯集中管理，易於維護。
- ✅ **Docker** 一鍵啟動，快速進入開發測試環境。
- ✅ 適合作為 **設計模式學習 / 面試展示專案**。

---

## 🧱 專案架構

本專案遵循 PSR-4 標準進行資料夾劃分：

```text
drink-shop/
├─ index.php               # 商品列表（前台）
├─ add_to_cart.php         # 加入購物車處理邏輯
├─ cart.php                # 購物車頁面顯示
├─ checkout.php            # 結帳頁面（呼叫 Service）
│
├─ src/
│  ├─ Contract/
│  │  └─ Drink.php         # 飲料介面 (Drink Interface)
│  │
│  ├─ Drink/               # 各類飲料實體類別
│  │  ├─ MilkTea.php
│  │  ├─ GreenTea.php
│  │  └─ Coffee.php
│  │
│  ├─ Factory/
│  │  └─ DrinkFactory.php   # 負責實例化飲料的工廠
│  │
│  ├─ Cart/                # 購物車實體與項目
│  │  ├─ Cart.php
│  │  └─ CartItem.php
│  │
│  └─ Service/
│     └─ CheckoutService.php # 處理訂單、金額計算等商業邏輯
│
├─ docker-compose.yml      # Docker 容器設定
└─ README.md               # 專案說明文件
```

🛠️ 技術實作重點
1. 工廠模式 (Factory Pattern)
透過 DrinkFactory 統一管理飲料物件的生產。當系統需要根據不同的 SKU (例如 MILK_TEA, COFFEE) 產生物件時，不需要在 index.php 寫大量的 if...else 或 switch，提升了程式碼的整潔度。

2. 商業邏輯抽離 (Service Layer)
結帳流程（如總額計算、庫存檢查）不寫在 checkout.php 中，而是封裝在 CheckoutService。這使得邏輯可以被重複利用（例如 API 或網頁端共用），也更方便進行單元測試。

3. SKU 管理
系統透過唯一的 SKU (Stock Keeping Unit) 來識別商品，確保在購物車、資料庫與工廠之間傳遞時的一致性。

🚀 快速啟動
環境需求
Docker / Docker Desktop

執行步驟
複製專案到本地：

Bash

git clone [https://github.com/Yunxiang777/drink-shop.git](https://github.com/Yunxiang777/drink-shop.git)
進入資料夾並啟動容器：

Bash

docker-compose up -d
打開瀏覽器訪問： http://localhost:8080

📝 授權
本專案採用 MIT 授權，歡迎任何形式的學習交流與引用。
