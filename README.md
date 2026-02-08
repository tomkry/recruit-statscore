# Football Events Application

Simple application for handling football events - recruitment task.

## Acceptance Criteria

The following business requirements must be met by the solution:

### Core business requirements
- [ ] System accurately logs and updates statistics upon receiving a **goal** event, including details such as scorer, assisting player, team, minute, and match ID.
- [ ] System accurately logs and updates records upon receiving a **foul** event, including details such as player at fault, affected player, team, match ID, and precise time of the foul.
- [ ] All event data is permanently stored and retrievable
- [ ] Relevant statistics are calculated and maintained for both event types
- [ ] Clients receive information about all events in real-time
- [ ] Data integrity is maintained at all times
- [ ] Historical data is preserved and accessible
- [ ] System can handle high volume of events

### Client communication requirements
- [ ] All clients receive event notifications
- [ ] Information is delivered in a timely manner
- [ ] Communication is reliable and consistent

### Recruitment requirements
- [ ] The solution should be provided as a GitHub repository at new branch with at least three meaningful commits
- [ ] Some kind of abstraction is allowed to demonstrate the solution over a fully functioning application
- [ ] Try to devote no more than 3 hours to solving the problem - anything you don't have time to do can be written as a plan for further action
- [ ] Try not to use AI tools. If you do - write down how you use it
- [ ] The solution presented is your colleague's PoC and is not a final contract for storing and exchanging data. If you believe the current implementation might be different, please include this in your changes
- [ ] You have full responsibility and influence over the final solution; the PoC is just a teaser – show off your skills

## Requirements

- Docker
- Docker Compose

## Installation and Setup

1. Build and run the container:
```bash
docker compose up --build -d
```

2. The application will be available at: `http://localhost:8080`

## Usage

### Foul Event

Send a POST request with a foul event:

```bash
curl -X POST http://localhost:8080/event/foul/123 \
  -H "Content-Type: application/json" \
  -d '{ "playerAtFault": "Adam Kobzik", "timestamp": 123, "minute": 13, "teamId": 3432,  "affectedPlayer": "Xavi" }'
```

### Goal Event

Send a POST request with a goal event:

```bash
curl -X POST http://localhost:8080/event/goal/123 \
  -H "Content-Type: application/json" \
  -d '{ "scorer":"Adam Kobzik", "timestamp":123, "minute": 44, "teamId":3432, "assistingPlayer":"Xavi" }'
```

### Get Event Info

Send a GET request to get full event info. Use event ID gathered from goal or foul registration response

```bash
curl -X GET http://localhost:8080/events/1231770487345585-0
```

### WebSocket instant notification

Connect to the WebSocket from node server. Using POSTman or Bruno.

```
ws://127.0.0.1:3000/game/123
```
# Notes

I used docker image for php server, redis for storing events, node to start server with WebSocket communication protocol.
PHP application is based on SlimPHP framework, especially for routig, but also DI.
I decided not to implement statistics to be fair against given time rule.
