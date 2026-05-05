# Environment Variables Configuration

This project requires the following environment variables to be set:

## Groq API Configuration
- `GROQ_API_KEY`: Your Groq API key for the chatbot functionality

## Gmail SMTP Configuration
- `GMAIL_APP_PASSWORD`: Your Gmail app password for sending emails

## Twilio Configuration
- `TWILIO_ACCOUNT_SID`: Your Twilio Account SID
- `TWILIO_AUTH_TOKEN`: Your Twilio Auth Token
- `TWILIO_FROM_NUMBER`: Your Twilio phone number

## Setup Instructions

1. Create a `.env` file in the project root (this file is gitignored)
2. Add the above variables with your actual credentials
3. The application will read these variables using `getenv()` or `$_ENV`

## Example .env file structure:
```
GROQ_API_KEY=your_groq_api_key_here
GMAIL_APP_PASSWORD=your_gmail_app_password_here
TWILIO_ACCOUNT_SID=your_twilio_account_sid_here
TWILIO_AUTH_TOKEN=your_twilio_auth_token_here
TWILIO_FROM_NUMBER=your_twilio_phone_number_here
```

**Important**: Never commit the `.env` file with actual credentials to version control.