FROM node:22-alpine AS assets
WORKDIR /app
COPY apps/web/package.json apps/web/package-lock.json apps/web/vite.config.js ./
RUN npm ci
COPY apps/web/resources ./resources
RUN npm run build

FROM nginx:1.27-alpine
COPY infra/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY apps/web/public /var/www/html/public
COPY --from=assets /app/public/build /var/www/html/public/build
