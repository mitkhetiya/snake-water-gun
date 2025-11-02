import random

"""

The outcomes are determined by the following rules:
- Snake beats Water
- Water beats Gun
- Gun beats Snake


'1' - snake
'-1'- water
'0' - gun

"""

computer=random.choice([1, -1, 0])
youstr = input("Enter your choice (S for Snake, W for Water, G for Gun): ").upper()
youDict = {'S': 1, 'W': -1, 'G': 0}
reversedict = {1: 'S', -1: 'W', 0: 'G'}

if youstr not in youDict:
    print("Invalid input! Please enter S, W, or G.")
else:
    you = youDict[youstr]

    print(f"you chose: {reversedict[you]}\ncomputer chose: {reversedict[computer]}")

    if computer == you:
        print("It's a tie!")
    elif (computer == 1 and you == -1) or (computer == -1 and you == 0) or (computer == 0 and you == 1):
        print("You lose!")
    else:
        print("You win!")

    
