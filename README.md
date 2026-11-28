# Firstlight Chat protocol

The wire contract between a Firstlight Chat server and its mobile clients.

- [`spec/v1.md`](spec/v1.md): identity, HTTP endpoints, delivery and read
  receipts, broadcasts, push payloads, sync and errors.
- [`fixtures/v1`](fixtures/v1): an example of every request, response,
  broadcast and push. [`firstlightui/chat-server`](https://github.com/firstlightui/chat-server)
  and [`firstlightui/chat`](https://github.com/firstlightui/chat) test their
  output against these files.

The controls that display a conversation, `<firstlight:chat>` and
`<firstlight:chat-composer>`, are part of
[Firstlight](https://firstlightui.dev/docs/components/chat) and work with any
backend. This protocol is one way to feed them.

Version 1 is a draft.

## License

MIT. See [LICENSE](LICENSE).
