#!/bin/bash
# Оптимизация webp-файлов с перезаписью оригиналов
# Требуется утилита cwebp (sudo apt install webp)

DIR="${1:-.}"
QUALITY=60
BACKUP_DIR="${DIR}/backup_webp"

mkdir -p "$BACKUP_DIR"

echo "📦 Папка: $DIR"
echo "🎯 Качество: $QUALITY%"
echo "💾 Резервная копия: $BACKUP_DIR"
echo

find "$DIR" -type f -iname "*.webp" | while read -r FILE; do
    BASENAME=$(basename "$FILE")
    BACKUP_FILE="$BACKUP_DIR/$BASENAME"
    TEMP_FILE="$(mktemp)"

    # Копируем оригинал в бэкап
    cp "$FILE" "$BACKUP_FILE"

    # Оптимизация (многопоточно, без потери прозрачности)
    cwebp -q $QUALITY -m 6 -mt "$FILE" -o "$TEMP_FILE" >/dev/null 2>&1

    if [ $? -eq 0 ]; then
        OLDSIZE=$(stat -c%s "$FILE")
        NEWSIZE=$(stat -c%s "$TEMP_FILE")
        mv "$TEMP_FILE" "$FILE"
        SAVED=$((100 - (NEWSIZE * 100 / OLDSIZE)))
        echo "✅ $BASENAME оптимизирован (−${SAVED}% трафика)"
    else
        echo "❌ Ошибка при обработке $BASENAME"
        rm -f "$TEMP_FILE"
    fi
done

echo
echo "✅ Оптимизация завершена. Оригиналы сохранены в $BACKUP_DIR"
