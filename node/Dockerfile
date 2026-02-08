FROM node:trixie-slim

WORKDIR /app

COPY package*.json ./

RUN npm install

EXPOSE 3000

CMD ["node", "server.js"]
