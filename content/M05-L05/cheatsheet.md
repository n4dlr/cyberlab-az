# M05-L05 Cheat Sheet — Cloud və konteyner

| Sahə | Təhlükəsiz Standart |
|---|---|
| **Shared Responsibility** | Data, IAM, Konfiqurasiya = Müştəri |
| **IAM / K8s RBAC** | Least Privilege (`*` QADAĞAN) |
| **S3 / Obyekt Saxlama** | `Block Public Access`, şifrələmə |
| **Metadata** | **IMDSv2** məcburi (SSRF token oğurluğuna qarşı) |
| **Konteyner** | `cap_drop: ALL`, `no-new-privileges`, `USER nonroot`, `docker.sock` YOX |
| **Image Skanı** | CI-da `trivy` / SBOM yoxlaması |
