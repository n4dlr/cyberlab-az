.PHONY: up down build logs test test-web test-orch test-security test-e2e import-content

up:
	cp -n .env.example .env || true
	docker compose up -d --build

down:
	docker compose down

logs:
	docker compose logs -f

import-content:
	docker compose exec web php artisan content:import

test-web:
	cd apps/web && php artisan test

test-orch:
	docker compose exec -T orchestrator python -m pytest -p no:cacheprovider -q

test-security:
	pytest -q tests/security

test-e2e:
	pytest -v tests/e2e

test: test-web test-orch test-security
