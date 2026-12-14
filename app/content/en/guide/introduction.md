# Introduction

ArixPHP is a PHP framework for building websites that are at home on traditional hosting.

Build content-driven websites with PHP, HTML, CSS, and JavaScript. Arix renders HTML on the server and provides routes, views, components, Markdown support, and translation catalogs. Add frontend interactivity where you need it.

The Arix CLI creates, serves, tests, and maintains projects on your development computer. The application includes the framework code it needs at runtime, so you do not install Composer or Node or run a frontend build on the deployment server. The server still needs a supported PHP runtime and web-server configuration; see [deployment](deployment).

## When to Use Arix {#when-to-use}

Arix is a good fit for business websites, portfolios, blogs, and documentation that benefit from straightforward development, reusable layouts, and deployment to traditional PHP hosting. Combine Markdown content, translations, and PHP logic to adapt the site to each project.

## What Arix Does Not Include {#what-arix-does-not-include}

Arix does not include databases, queues, events, or user management, and it is not intended for building administration panels. Although it supports other HTTP methods, such as POST, they are not the recommended approach; routes should generally use GET.

## Choosing a Tool {#choosing-a-tool}

Consider how the site will be published and maintained, and which capabilities it will need after delivery:

- **Arix** is a good fit when you want to develop with PHP, reuse components, and retain the ability to run server-side logic. The CLI helps you create, test, and maintain the project on your computer.
- **A static site generator** may be sufficient when you prefer to generate HTML before publishing and do not need PHP to run when visitors access the site. The generated files can also be uploaded directly to hosting.
- **A CMS with an editorial dashboard** makes it easier for a client or content team to create and update pages without working in code.
- **An application framework** provides a more suitable foundation for products that require accounts, databases, or complex business processes.

For example, an agency can use Arix to deliver a bilingual business site with service pages and a blog. If the client needs to manage posts through a dashboard, a CMS may be a better fit for their workflow.

## Getting Started {#getting-started}

Start with [installation](installation), then follow [your first application](first-application) to build and test a page.
