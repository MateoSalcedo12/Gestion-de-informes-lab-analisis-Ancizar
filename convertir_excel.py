# -*- coding: utf-8 -*-
import openpyxl
import csv
import os

print("=" * 60)
print("  CONVERSION DE EXCEL A CSV CON OPENPYXL")
print("=" * 60)
print()

excel_file = r'storage\app\private\data.xlsx'
csv_file = r'storage\app\private\data.csv'

if not os.path.exists(excel_file):
    print("ERROR: No se encontro el archivo Excel")
    print(f"   Buscado en: {os.path.abspath(excel_file)}")
    input("\nPresiona Enter para salir...")
    exit(1)

print(f"Leyendo Excel: {excel_file}")

try:
    workbook = openpyxl.load_workbook(excel_file, data_only=True)
    sheet = workbook.active
    
    total_rows = sheet.max_row
    print(f"Total de filas en Excel: {total_rows:,}")
    print()
    
    print("Convirtiendo a CSV...")
    with open(csv_file, 'w', newline='', encoding='utf-8') as csvfile:
        csv_writer = csv.writer(csvfile)
        
        for row_num, row in enumerate(sheet.iter_rows(values_only=True), 1):
            csv_writer.writerow(row)
            
            if row_num % 100 == 0:
                percentage = (row_num / total_rows) * 100
                print(f"  Procesadas {row_num:,} filas... ({percentage:.1f}%)")
    
    print()
    print("EXITO: Conversion completada!")
    print(f"Archivo guardado: {csv_file}")
    print(f"Total de filas convertidas: {total_rows:,}")
    print()
    
except Exception as e:
    print(f"ERROR al convertir: {str(e)}")
    input("\nPresiona Enter para salir...")
    exit(1)

print()
input("Presiona Enter para continuar...")
