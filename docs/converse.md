# Laravel Converse

Panda includes [Laravel Converse](https://laravel.com/docs/converse) for building AI-powered chat bots across Slack, Telegram, GitHub, and web chat.

## Configuration

1. Set your AI provider API key in `.env` (for example, `OPENAI_API_KEY`). See the [Laravel AI SDK configuration docs](https://laravel.com/docs/ai-sdk#configuration) for supported providers.
2. Review bot routing in [`routes/bot.php`](../routes/bot.php) and configuration in [`config/converse.php`](../config/converse.php).
3. Customize the default assistant agent in [`app/Ai/Agents/Assistant.php`](../app/Ai/Agents/Assistant.php).

## Testing & Platform Setup

- **Test locally in your terminal**:
  ```bash
  php artisan converse:chat
  ```
- **Configure platform connections** (Slack, Telegram, GitHub):
  ```bash
  php artisan converse:setup
  ```
