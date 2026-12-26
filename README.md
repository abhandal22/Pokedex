# project_i2w8g_o1q7n_y0m2t

## Extra Info About SQL DDL Implementation


**Participation constraint between Poke_Found_In and Region_TakesPlace_R1 could not be enforced due to lack of assertions.**
- Would just need to make sure every region has at least one appearance in the Poke_Found_In table and would cascade deletes on Region_TakesPlace_R1 and would allow deletes on Poke_Found_In as long as it’s not the last entry for a region in the case of it being the last entry, take no action.

**Participation constraint between Pokemon_Trains_R1 and Trainer_Belongs_Originates_R1 could not be enforced due to lack of assertions.**
- Would just need to make sure every trainer has at least one appearance in the Pokemon_Trains_R1 table and would set NULL in Pokemon_Trains_R1 for deletes on Trainer_Belongs_Originates_R1 and would allow deletes on Pokemon_Trains_R1 as long as it’s not the last entry for a trainer in the case of it being the last entry, take no action.

**Participation constraint between Pokemon_Trains_R1 and Learns could not be enforced due to lack of assertions.**
- Would just need to make sure every pokemon has at least one appearance in the Learns table and would cascade deletes on Pokemon_Trains_R1 and would allow deletes on Learns as long as it’s not the last entry for a pokemon in the case of it being the last entry, take no action.

**Participation constraint between Trainer_Belongs_Originates_R1 and Gym_Leader_Found_R1 could not be enforced due to lack of assertions.**
- Would just need to make sure every trainer has at least one appearance in the Gym_Leader_Found_R1 table and would cascade delete in Gym_Leader_Found_R1 for deletes on Trainer_Belongs_Originates_R1 and would allow deletes on Gym_Leader_Found_R1 as long as it’s not the last entry for a region in the case of it being the last entry, take no action.

## Cited Sources: 

Form Handling/Basic Syntax/Selecting and Handling Data:
https://www.w3schools.com/php/default.asp

Language Reference/Control Structures:
https://www.php.net/manual/en/index.php

Extra:
https://www.quora.com/How-can-one-make-a-PHP-site-refresh-after-submitting-data-from-a-form-to-MySQL








