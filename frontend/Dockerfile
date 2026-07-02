# Node 22 (最新LTS) 開発用イメージ
FROM node:22-alpine

WORKDIR /app

# 起動時: 依存導入 → Vite開発サーバ起動（コンテナ外へ公開）
# node_modules は匿名ボリューム上に空ディレクトリとして存在するため、
# ディレクトリの有無ではなく vite バイナリの有無で判定する。
CMD ["sh", "-c", "[ -x node_modules/.bin/vite ] || npm install; npm run dev -- --host 0.0.0.0"]

EXPOSE 5173
