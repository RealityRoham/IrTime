# Security Policy

## Supported Versions

| Version | Supported |
| --- | --- |
| 1.1.x | ✅ |
| < 1.1 | ❌ |

## Reporting a Vulnerability

If you discover a security vulnerability in IrTime, please **do not open a public issue**.

Instead, report it privately:

1. Email **roham2283@gmail.com** with the subject `IrTime Security`, or
2. Use GitHub's private vulnerability reporting on this repository.

Please include:

- A description of the vulnerability
- Steps to reproduce or a proof of concept
- Affected versions
- Any potential impact you identified

**What happens next:**

- You will receive an acknowledgment within **48 hours**.
- The issue will be investigated and a fix will be prepared.
- Once fixed, a new release will be published and you will be credited (unless you prefer to stay anonymous).

## Scope

The following are considered in scope:

- Time/date calculation correctness (calendar edge cases)
- Plugin API misuse that could crash the server
- Form handling and packet processing issues

The following are out of scope:

- Vulnerabilities in PocketMine-MP itself
- Issues requiring a malicious server operator attacking themselves

---

This document is also available in **Persian**: [SECURITY.fa.md](SECURITY.fa.md)
