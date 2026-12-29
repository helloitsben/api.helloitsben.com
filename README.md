# api.helloitsben.com
A totally unnecessary api backend project for my website... yet here we are.

[![Build and Deploy](https://github.com/helloitsben/api.helloitsben.com/actions/workflows/build-and-deploy.yml/badge.svg)](https://github.com/helloitsben/api.helloitsben.com/actions/workflows/build-and-deploy.yml)

##  Overview
I spent over 15 years Architecting and implementing software in .NET and totally heads down in my professional job that my personal projects took a back seat. I haven't touched any of my personal projects in years so I decided to turn my website into a mini web application just for the hell of it. As much as I wanted to do this in C#, Python even crossed my mind, I had to create this in PHP.  Is it overkill? Yep, was it necessary? Nope. But I just wanted to do it for fun. This is nothing serious and not really meant as software meant for any high security, high performing web applications. I decided to create this back end in PHP for several reasons:
- My hosting company supports PHP
- I am not stupid rich and can't afford to host anything on Azure lol
- My host does support python... but I am on their shared hosting plan which doesn't allow long running processes... (see below)
- I am not bougie enough to upgrade to their Virtual Private Server plan which let's me run my own server which I can run an full python  web application without the host shutting it down after 60 seconds. LOL

So, on to the good stuff

### Languages/ Frameworks used

#### Main Language
- PHP 8.6
##### Frameworks
- [Slim Framework 4](https://www.slimframework.com/ "Slim Framework 4")

### The API endpoints
This is not a full blown API with full CRUD or top of the line security. I took public information displayed on the site and shoved it into API endpoints. Why? So I can build  a front-end with any language and call it... and also because I can...


|Endpoint   |Description   |
| :------------ | :------------ |
|`/about`   |Returns the About me section.   |
|`/experience`   |Returns the Experience section.   |
|`/hobby`   |Returns the hobby section.   |
|`/links`   |Returns a list of links to my other Social Media Platforms.   |
|`/link/{id}`   |Returns a link by ID.   |
|`/link/title/{name}`   |Returns a link by  friendly name.   |

## AI Assistance & Acknowledgements

- **Author & Project Direction:** Ben (human author)
- **AI Assistance:** Parts of this codebase were written and refactored with the help of Google Gemini and Claude Code (Claude Sonnet 4.6, Anthropic).  All code and documentation were human-reviewed and tested.

## Disclaimer

- **Educational & Non-Commercial Use:** This repository is shared for educational and personal reference purposes only. It is not offered for sale, and no monetary compensation is expected or requested.
- **Trademarks:** All product, software, platform, and brand names mentioned in this repository are the property of their respective owners, and their mention does not imply affiliation or endorsement.
