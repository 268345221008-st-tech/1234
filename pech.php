import random

secret = random.randint(1, 10)
guess = int(input("ทายตัวเลขระหว่าง 1 ถึง 10: "))

if guess == secret:
    print("ถูกต้อง!")
else:
    print(f"ผิด! คำตอบคือถูกต้องที่สุดxxx {secret}")