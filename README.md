# Career Test - キャリア診断サイト

超初心者向けのウェブサイト開発プロジェクトです。

## 📋 プロジェクト概要

10問の性格診断アンケートに答えると、おすすめの職業が表示される診断サイトです。
結果画面では5つのパラメータ（5角形グラフ）が表示されます。

## 🛠️ 使用技術

構成（フロント SPA + REST API の分離型）は維持しつつ、各技術を最新版で構築しています。

### フロントエンド
- React 19
- TypeScript
- Vite 8
- Recharts 3（5角形グラフ用）
- React Router 7

### バックエンド
- PHP 8.4
- Laravel 12
- MySQL 8.4

### 開発環境
- Docker Compose
- VS Code
- Git & GitHub

## 📁 ディレクトリ構成

```
Careertest/
├── backend/                 # Laravel バックエンド
│   ├── app/
│   ├── database/
│   │   └── migrations/     # データベース設定
│   ├── routes/
│   │   └── api.php         # API ルート定義
│   └── .env                # 環境変数
├── frontend/               # React フロントエンド
│   ├── src/
│   │   ├── api/            # APIクライアント
│   │   ├── components/     # React コンポーネント
│   │   ├── pages/          # ページコンポーネント
│   │   ├── types.ts        # 型定義
│   │   └── App.tsx
│   └── package.json
├── docker-compose.yml      # Docker 設定
├── questionnaire_points.md # 設問・配点の設計
└── README.md               # このファイル
```

## ▶️ セットアップと起動

Docker Compose で3サービス（DB / バックエンド / フロントエンド）を一括起動します。

```bash
docker compose up --build
```

初回起動時、バックエンドコンテナが自動で以下を実行します。

- Composer 依存のインストール
- DB の起動待機 → マイグレーション & シード（設問・職種データの投入）

起動後にアクセスできます。

| サービス | URL |
|----------|-----|
| フロントエンド（診断画面） | http://localhost:5173 |
| バックエンド API | http://localhost:8000/api |

### 主なAPIエンドポイント

| メソッド | パス | 説明 |
|----------|------|------|
| GET | `/api/questions` | 10問と選択肢を取得 |
| POST | `/api/diagnose` | 回答（`{"choiceIds": number[]}`）から5パラメータと判定職種を返す |

### テスト

```bash
# バックエンド（PHPUnit）
docker compose exec backend php artisan test

# フロントエンド（型チェック + ビルド）
docker compose exec frontend npm run build
```

## 🚀 開発フェーズ

### ✅ フェーズ1：環境構築とデータベース設計
- Docker Compose の設定
- Laravel プロジェクト初期化
- React プロジェクト初期化
- データベーステーブル設計

### 📋 フェーズ2：バックエンド基礎
- API エンドポイント開発
- 質問・回答・職業データの管理

### 🎨 フェーズ3：フロントエンド基礎
- React + TypeScript 環境構築
- 簡単なコンポーネント作成

### 🔧 フェーズ4～6：各機能実装
- アンケート機能
- 結果表示・職業判定
- 5角形グラフ表示

## 📝 アンケート設計

10問の質問、各質問4つの選択肢
各選択肢に以下の5つのパラメータが割り当てられています：
- コミュニケーション力
- 継続力
- 行動力
- 解決力
- 協調性

詳細は `questionnaire_points.md` を参照してください。

## 🏢 職業判定

10職種のいずれかに自動判定されます：
営業、エンジニア、デザイナー、マネージャー、コンサルタント、
カウンセラー、企画職、事務職、研究職、医療職

回答から算出した5パラメータのベクトルと、各職種の理想プロフィールとの
**コサイン類似度**を比較し、最も近い職種を判定します（判定方式の詳細は
`questionnaire_points.md` を参照）。
