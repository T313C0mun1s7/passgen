# Passgen Changelog

## December 15, 2026

- Switched generated passwords and character examples to Monaspace Xenon.

## December 11–12, 2026

### Features

- Added optional letter-first password generation.
- Added optional spaces with increased probability and visual indicators.
- Introduced a maximum batch size of 1,000 passwords.

### Security

- Replaced legacy password generation with cryptographically secure randomness.
- Disabled caching of generated passwords.
- Strengthened server-side input validation.

### Usability

- Improved mobile responsiveness and automatic text scaling.
- Modernized clipboard functionality with reliable success and failure feedback.
- Improved character readability and corrected ambiguous character exclusions.

### Infrastructure

- Self-hosted all fonts, eliminating external font dependencies.
- Established a protected branch and pull request workflow.
- Verified automated deployment through Enhance.

### Documentation

- Updated the README, feature descriptions, installation instructions, and screenshot.
