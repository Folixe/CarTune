"""Bangun kandidat acuan harga jual perangkat dari satu penawaran per toko dan SKU."""

import csv
import json
from collections import defaultdict
from pathlib import Path
from statistics import mean, median


def train(rows):
    groups = defaultdict(dict)
    for row in rows:
        key = (row["kategori"], row["merek"], row["model"], row["satuan"])
        seller = row["toko"].strip().casefold()
        price = int(row["harga_tayang_idr"])
        if not all(key) or not seller or price <= 0 or not row["url_sumber"].startswith("https://"):
            raise ValueError(f"Penawaran tidak lengkap untuk {key}")
        if seller in groups[key]:
            raise ValueError(f"Dua penawaran dari toko yang sama untuk {key}")
        groups[key][seller] = price

    records = []
    errors = []
    if not groups:
        raise ValueError("Dataset penawaran kosong")
    for (category, brand, model, unit), offers in sorted(groups.items()):
        prices = list(offers.values())
        records.append({
            "kategori": category, "merek": brand, "model": model, "satuan": unit,
            "jumlah_toko": len(offers), "minimum_idr": min(prices),
            "median_idr": round(median(prices)), "maksimum_idr": max(prices),
        })
        for seller, price in offers.items():
            other_prices = [value for shop, value in offers.items() if shop != seller]
            if other_prices:
                errors.append(abs(price - median(other_prices)))

    return {
        "metode": "median harga tayang per SKU dan satuan",
        "lingkup": "referensi perangkat lintas kota",
        "jumlah_penawaran": sum(map(len, groups.values())),
        "uji_toko_disisihkan": {
            "jumlah_terprediksi": len(errors),
            "mae_idr": round(mean(errors)) if errors else None,
        },
        "perangkat": records,
    }


if __name__ == "__main__":
    directory = Path(__file__).resolve().parent
    with (directory / "penawaran-perangkat.csv").open(encoding="utf-8-sig", newline="") as source:
        result = train(csv.DictReader(source))
    output = directory / "kandidat-acuan-perangkat.json"
    output.write_text(json.dumps(result, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(result["jumlah_penawaran"], "penawaran.", result["uji_toko_disisihkan"])
