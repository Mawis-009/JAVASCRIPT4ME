#include <stdio.h>
#include <conio.h>
#include <math.h>
#include <stdlib.h>
#define f(x) (x * x * x - 3 * x - 5)
#define E 0.001

int main() {
    float f1, f2, x0, x1, x2, f0;
lbl1:
    printf("Enter initial guess values: ");
    scanf("%f %f", &x1, &x2);
    f1 = f(x1);
    f2 = f(x2);
    
    if ((f1 * f2) >= 0) {
        printf("Incorrect guess values, choose next values.\n");
        goto lbl1;
    }
    else {
lbl2:
        x0 = (x1 + x2) / 2;
        f0 = f(x0);
        
        if (f0 == 0) {
            printf("The required root is: %f", x0);
            exit(0);
        }
        else if (f0 * f1 < 0) {
            x2 = x0;
        }
        else {
            x1 = x0;
        }
        
        if (fabs((x2 - x1) / x2) <= E) {
            printf("The required root is: %f", x0);
        }
        else {
            goto lbl2;
        }
    }
    return 0;
}

