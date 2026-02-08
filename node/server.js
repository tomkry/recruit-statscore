const express = require('express');
const { WebSocketServer } = require('ws');
const Redis = require('ioredis');

const app = express();
const PORT = 3000;

const server = app.listen(PORT, () => {
    console.log(`Serwer Express działa na porcie ${PORT}`);
});

const wss = new WebSocketServer({ noServer: true });

server.on('upgrade', (request, socket, head) => {
    const { pathname } = new URL(request.url, `http://${request.headers.host}`);

    // Sprawdzamy czy ścieżka pasuje do wzorca /game/:matchId
    if (pathname.startsWith('/game/')) {
        wss.handleUpgrade(request, socket, head, (ws) => {
            wss.emit('connection', ws, request);
        });
    } else {
        socket.destroy();
    }
});

// 3. Logika połączeń WebSocket i Redis Pub/Sub
wss.on('connection', async (ws, request) => {
    const urlParts = request.url.split('/');
    const matchId = urlParts[urlParts.length - 1];

    console.log(`Nowe połączenie WS dla meczu: ${matchId}`);

    // Każdy klient potrzebuje własnej subskrypcji Redis (osobne połączenie)
    const redisSubscriber = new Redis({
        host: 'redis', // Nazwa usługi Redis w docker-compose
        port: 6379,
    });
    const channel = `game:${matchId}`;

    await redisSubscriber.subscribe(channel);

    // Kiedy Redis otrzyma wiadomość, wyślij ją przez WebSocket do klienta
    redisSubscriber.on('message', (chan, message) => {
        if (ws.readyState === ws.OPEN) {
            ws.send(message);
        }
    });

    // Obsługa zamknięcia połączenia
    ws.on('close', () => {
        console.log(`Klient rozłączony od meczu ${matchId}`);
        redisSubscriber.quit(); // Zamykamy połączenie Redis
    });

    ws.on('error', console.error);
});
