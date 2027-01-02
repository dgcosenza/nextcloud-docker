# Changelog

All notable changes to the `dgcosenza/nextcloud` Debian 13 container packaging and CI workflows are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/). Maintained by **Daniel G. Cosenza from FNX Labs**.

## [Unreleased] — 2026-11-26

### Fixed
- Restored the Daily build to green by patching the bundled Nextcloud `3rdparty` Composer packages that the all-severity vulnerability gate correctly flagged: `symfony/filesystem` and `symfony/http-foundation` to `v7.4.23`, `symfony/routing` to `v6.4.50`, and `web-auth/webauthn-lib` to a patched build with the upstream `5.3.5` fix for `GHSA-gq4g-fpc9-vjfq` (4.x API preserved for Nextcloud compatibility). No scan gate was weakened.

---
<!-- changelog:auto -->

## [35.0.4] — 2027-01-02

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (54 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:f5c1c42c342c1e845d9c3b50cdf03fc93f7cf14053b24b7a300f4965ad1fea63` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2027-01-01

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (54 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:3b5c8b1e1f0c9e12dbb8048d1b87176a678ec0bd0a26c3eafb25554de092f1b8` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-31

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-140360`, `CVE-2026-140363`, `CVE-2026-140364`, `CVE-2026-140370`, `CVE-2026-140373`, `CVE-2026-140374`, `CVE-2026-140378`.
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:cfd92f68c03fc642e8879b03c167cffd28027b96643763247c7c03d5c85ae3a1` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-30

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (60 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:51f8e6d7612afe5f3847e060ecd31c900909ce92ab14b73c7c51a1e206bcd949` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-29

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (60 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:a2e24790299385f0a58076bd84d784b354bad5d2e7a8a64160a560f436701c46` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-28

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (60 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:18d079876488933ba7d5aad0d8af74df55d27d6c66c16d06f21a11ed2d262412` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-27

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (60 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:aec9a8b09034711ac4450206c7ab8428f5a114b748f470f49c01b71cfcc4bcce` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-26

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (60 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:f88e922ee69867fc15182e9a7da94b95731ef5f6310d35c1585047533e830ab1` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.4] — 2026-12-25

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (60 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:8356f37e9366400ffe253db7439a6cb91b429f47116f4d48f1a885a6c5c28a58` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-24

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-140372`.
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:a3165075665dac36fa5a80de0874b569f926b7d86460eae3e82828f6abf4bc4b` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-23

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-135109`.
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:593da8e49846e32c538d1620cce6e8eca7a18f57a479493ca114dedaf9b9fb2e` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-22

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (61 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:980255a876aac313acce7618c94bcf02d009b1546d342797bb7cafd0e1df94be` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.4] — 2026-12-21

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (59 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:d49083df650e14613e699b3327e6d5d9e2b30bc5fcdde54ba00af84c353bb844` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.4] — 2026-12-20

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (59 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:6a632f50d3dd306962b305da8d4e41cdb3ca02f91ca854311334ebaaa24579ee` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-19

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream changes:
  - Refreshed debian:trixie-slim base image digest.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (59 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:c7ed55e312fe37104e1992e126c47cc0e8e9206c05a620a57dc3e3fcfb3e315c` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-18

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (57 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:fa2a8978e12d975820f9c8c3ef52c5237a5a90d79ac58d3baa98778c99967f76` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-17

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.29`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-125628`.
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:06d7dfe8ac689e2c8450b68692ea2a7cbe004522954e5fc3aa45ea932eb8f3e2` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-16

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (54 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:5864323959747e8bcb10373fafed4f09583ac34ae206f98d18a73ffa2909de23` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.4] — 2026-12-14

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (53 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:cbf299fbf82a412a57a42355f8a3414aeb261c4d8e264f2a1c6a003504dd33f3` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-13

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (53 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:1599a8164d27aa4879a6bb0996aca80be47eeaa7ad8d95fd9f93c95fa6946196` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.4] — 2026-12-12

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (53 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:e90be3729114b64478eb07057b78f575530639db3342d23cfd2b2095265f1926` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-11

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (53 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:477b42e8518149a4f99662887b23ad2c8345225c99677d25af1fc47e5b582107` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.4] — 2026-12-10

### Automated Daily Build
- Verified components: Nextcloud `35.0.4`, NGINX `1.30.9`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream changes:
  - Nextcloud updated from 35.0.3 to 35.0.4.
  - Official stable NGINX updated from 1.30.8 to 1.30.9.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (53 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:8f07c643645152d436856b01aa88e457af57f3c6aad961fcdccde45eba1c4319` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-12-08

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (53 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:3d3a374ab73454b7ff360f55d809dd3a288579d0350a0f9ac66870ded2ddb92d` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-12-07

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (50 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:f4e794ec4d79d484eaa111a74f665bbee9cdcdb5970dc0e00cb2e417fb0f59e9` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-12-06

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-125201`, `CVE-2026-125202`, `CVE-2026-125203`, `CVE-2026-125204`, `CVE-2026-125209`, `CVE-2026-125212`, `CVE-2026-125213`, `CVE-2026-125214`, `CVE-2026-125229`, `CVE-2026-125233`, `CVE-2026-125244`, `CVE-2026-125250`, `CVE-2026-125259`, `CVE-2026-125262`, `CVE-2026-125267`, `CVE-2026-135706`, `CVE-2026-135709`, `CVE-2026-135722`, `CVE-2026-135723`, `CVE-2026-135725`, `CVE-2026-135734`, `CVE-2026-135736`, `CVE-2026-135737`, `CVE-2026-135738`, `CVE-2026-135739`, `CVE-2026-135740`, `CVE-2026-135742`, `CVE-2026-135743`, `CVE-2026-137907`, `CVE-2026-58049`, `CVE-2026-64830`, `CVE-2026-64832`, `CVE-2026-64833`, `CVE-2026-64834`, `CVE-2026-64835`, `CVE-2026-66036`, `CVE-2026-66039`, `CVE-2026-66040`, `CVE-2026-66041`, `CVE-2026-70628`, `CVE-2026-70632`, `CVE-2026-75141`, `CVE-2026-75142`, `CVE-2026-75143`, `CVE-2026-75144`, `CVE-2026-75146`.
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:d9daf43dfba1fd7876d8d51c5ecdac726586885bda241e1476f713440a75490d` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-12-05

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-107494`, `CVE-2026-124709`.
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:81c35d91a3de5c0a201d40ceb1a9700d4c93034198b4cea004b3f29a4d1b9f5f` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-12-04

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (95 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:f6e0f70e6045c128750a67a2a0b46c9f5247ac7cc61b0521e7b94cd211989426` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-12-03

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-36849`.
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:360b5efafc444d631e669182189f3e89225005ed60851bb2d273fb3c7f2c764d` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-12-01

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (78 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR + GitLab): `dgcosenza/nextcloud@sha256:b33c7ed2d267381bf74b10ab7e7a9a8b281d997f007de7b1efb70fe127191b81` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.3] — 2026-11-30

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- CVEs resolved since previous scan: `CVE-2026-86139`.
- Published multi-arch digest (Docker Hub + GHCR): `dgcosenza/nextcloud@sha256:430b30c848e8229c2321a05757832040641854e4771eb37f98ea542d8f96e7e5` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-11-29

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (74 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR): `dgcosenza/nextcloud@sha256:5d2bd0c0b71aa18885ce386daa0b6b4b8c6df1a18969f370a72cb387497630f9` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.3] — 2026-11-28

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (74 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR): `dgcosenza/nextcloud@sha256:96da65456bbeaf99e1d2d66a64d0764d26881bf4b9df1b6f684d5dc0a2c7dd44` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).

---

## [35.0.3] — 2026-11-27

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (74 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR): `dgcosenza/nextcloud@sha256:628f01326645cd8c7962d2190efaa975a095696bdfaa27090eeaff78509e9981` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.3] — 2026-11-26

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable findings of any severity** in Trivy and Grype (SBOM scan) (74 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR): `dgcosenza/nextcloud@sha256:355845be275d91cfaf25cd799a3415553210888484dc69299a532559b579ca4f` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.3] — 2026-11-25

### Automated Daily Build
- Verified components: Nextcloud `35.0.3`, NGINX `1.30.8`, PHP-FPM `8.4.28`, Base OS `Debian 13.8 (trixie-slim)`.
- Architectures verified: `linux/amd64, linux/arm64` (native smoke tests + Dive efficiency gate).
- Upstream status: no new upstream release since previous build; refreshed base OS and dependencies.
- Vulnerability gate: **0 fixable Critical/High** in Trivy and Grype (SBOM scan) (72 upstream-unfixed).
- Published multi-arch digest (Docker Hub + GHCR): `dgcosenza/nextcloud@sha256:a9ebb6eec412203c0ecb929ffa3e064b2cf24f4fb730e6b7026b0d8d46b6385a` (Cosign OIDC signed + SPDX/CycloneDX SBOM + SLSA L3 provenance).
---

## [35.0.3] — 2026-11-24

### Added
- Initial **Debian 13 (`trixie-slim`)** image for **Nextcloud 35.0.3** (SHA-256 verified) with source-built **NGINX 1.30.8** (HTTP/3 QUIC + dynamically linked `ngx_brotli`) and **PHP 8.4 FPM**.
- Full drop-in `/config` and `/data` layout compatibility (`PUID`/`PGID` user `abc`, `/app/www/public` symlinks, `occ` CLI helper, non-root `cron.php` loop, downgrade protection, and `notify_push` sidecar compatibility).
- Seven-step automated daily CI pipeline (`.github/workflows/daily.yml`) with Trivy and Grype fixable Critical/High blocking gates, Syft SPDX SBOM, smoke test (`tests/smoke.sh`), automated docs/Hub sync, and `ci-failure` issue alerting.
